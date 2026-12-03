<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AlurPengiriman
{
    public function __construct(
        private PemeriksaanPembayaranPengiriman $pemeriksaan
    ) {
    }

    public static function tersedia(): bool
    {
        return DB::connection()
            ->getSchemaBuilder()
            ->hasTable('kendala_pengiriman');
    }

    public function proses(User $admin, int $id)
    {
        abort_unless($admin->is_admin, 403);
        abort_unless(self::tersedia(), 503);

        return DB::transaction(function () use ($admin, $id) {
            $pesanan = Pesanan::lockForUpdate()->findOrFail($id);
            if ($pesanan->status_pesanan !== 'Menunggu') {
                return back()->with(
                    'error',
                    'Perubahan status pesanan tidak diizinkan.'
                );
            }

            if (
                $pesan = $this->pemeriksaan
                    ->hambatanPembayaranMidtrans($pesanan, 'Diproses')
            ) {
                return back()->with('error', $pesan);
            }

            $data = $pesanan->pengiriman()->lockForUpdate()->get();

            if (
                $data->count() !== 1
                || $data->first()->status_pengiriman !== 'Menunggu'
                || !$data->first()->menggunakanEkspedisi()
            ) {
                return back()->with(
                    'error',
                    'Catatan pengiriman tidak tersedia atau tidak sesuai.'
                );
            }

            $pengiriman = $data->first();

            $pesanan->update([
                'status_pesanan' => 'Diproses',
            ]);

            $this->ubah(
                $pengiriman,
                $admin,
                Pengiriman::DISIAPKAN,
                ['status_pengiriman' => 'Diproses']
            );

            return back()->with(
                'success',
                'Pesanan mulai disiapkan.'
            );
        }, 3);
    }

    public function jalankan(
        User $pelaku,
        Pengiriman $target,
        string $aksi,
        array $data = []
    ): void {
        abort_unless(self::tersedia(), 503);
        DB::transaction(function () use ($pelaku, $target, $aksi, $data) {
            // Urutan penguncian mengikuti webhook Midtrans:
            // pesanan, pembayaran, rekonsiliasi, pengiriman.
            $pesanan = Pesanan::lockForUpdate()
                ->findOrFail($target->pesanan_id);

            abort_unless(match ($aksi) {
                'siapkan',
                'tindak-lanjut',
                'kirim-ekspedisi',
                'sampai-ekspedisi' => $pelaku->is_admin,

                'terima',
                'kendala' => !$pelaku->is_admin
                    && (int) $pesanan->user_id === (int) $pelaku->id,

                default => false,
            }, 403);

            if (
                in_array($aksi, [
                    'siapkan',
                    'terima',
                    'kirim-ekspedisi',
                    'sampai-ekspedisi',
                ], true)
                && ($pesan = $this->pemeriksaan
                    ->hambatanPembayaranMidtrans($pesanan, $aksi))
            ) {
                $this->tolak($pesan);
            }

            $catatan = $pesanan->pengiriman()
                ->lockForUpdate()
                ->get();

            $pengiriman = $catatan->first();

            if (
                $catatan->count() !== 1
                || $pengiriman->id !== $target->id
            ) {
                $this->tolak('Catatan pengiriman perlu diperiksa.');
            }

            $aktif = $pengiriman->kendala()
                ->whereNull('diselesaikan_at')
                ->first();

            if (!$pengiriman->menggunakanEkspedisi()) {
                $this->tolak('Informasi ekspedisi tidak valid.');
            }

            $tahap = $pengiriman->tahap();

            $diperbolehkan = match ($aksi) {
                'siapkan' => $tahap === Pengiriman::DISIAPKAN
                    && $pesanan->status_pesanan === 'Diproses',

                'kirim-ekspedisi' => $tahap === Pengiriman::SIAP
                    && $pesanan->status_pesanan === 'Diproses'
                    && !$pengiriman->memilikiResi(),

                'sampai-ekspedisi' => $tahap === Pengiriman::PERJALANAN
                    && $pesanan->status_pesanan === 'Dikirim'
                    && $pengiriman->memilikiResi(),

                'terima' => $tahap === Pengiriman::SAMPAI
                    && $pesanan->status_pesanan === 'Dikirim'
                    && $pengiriman->memilikiResi(),

                'kendala' => $tahap === Pengiriman::SAMPAI
                    && $pesanan->status_pesanan === 'Dikirim'
                    && $pengiriman->memilikiResi(),

                'tindak-lanjut' => $aktif
                    && (int) $data['kendala_id'] === (int) $aktif->id
                    && in_array($tahap, [
                        Pengiriman::PERJALANAN,
                        Pengiriman::SAMPAI,
                    ], true),

                default => false,
            };

            if (
                !$diperbolehkan
                || ($aktif && $aksi !== 'tindak-lanjut')
            ) {
                $this->tolak(
                    'Tindakan tidak tersedia pada status ini '
                    . 'atau masih ada kendala aktif.'
                );
            }

            switch ($aksi) {
                case 'siapkan':
                    $this->ubah(
                        $pengiriman,
                        $pelaku,
                        Pengiriman::SIAP,
                        [],
                        'Barang selesai dikemas dan siap diserahkan ke ekspedisi.'
                    );

                    break;

                case 'kirim-ekspedisi':
                    $simulasi = (bool) ($data['simulasi'] ?? false);

                    if ($simulasi) {
                        if (!config('services.rajaongkir.simulasi_pengiriman')) {
                            $this->tolak(
                                'Mode simulasi pengiriman tidak aktif.'
                            );
                        }

                        $resi = 'SIM-' . $pengiriman->ekspedisi
                            . '-' . $pengiriman->id
                            . '-' . Str::upper(Str::random(10));
                    } else {
                        $resi = strtoupper(
                            trim($data['nomor_resi'] ?? '')
                        );

                        if (
                            !preg_match('/\A[A-Z0-9-]{5,100}\z/', $resi)
                            || str_starts_with($resi, 'SIM-')
                        ) {
                            $this->tolak(
                                'Nomor resi ekspedisi tidak valid.'
                            );
                        }
                    }

                    if (
                        Pengiriman::where(
                            'ekspedisi',
                            $pengiriman->ekspedisi
                        )
                            ->where('nomor_resi', $resi)
                            ->where('id', '!=', $pengiriman->id)
                            ->exists()
                    ) {
                        $this->tolak('Nomor resi sudah digunakan.');
                    }

                    $pesanan->update([
                        'status_pesanan' => 'Dikirim',
                    ]);

                    $this->ubah(
                        $pengiriman,
                        $pelaku,
                        Pengiriman::PERJALANAN,
                        [
                            'nomor_resi' => $resi,
                            'simulasi_pengiriman' => $simulasi,
                            'status_pengiriman' => 'Dikirim',
                            'waktu_dikirim' => now(),
                        ],
                        $simulasi
                        ? 'Simulasi: barang dalam perjalanan.'
                        : 'Admin mencatat penyerahan barang ke ekspedisi.'
                    );

                    break;

                case 'sampai-ekspedisi':
                    $this->ubah(
                        $pengiriman,
                        $pelaku,
                        Pengiriman::SAMPAI,
                        [],
                        $pengiriman->simulasi_pengiriman
                        ? 'Simulasi: barang telah sampai di alamat tujuan.'
                        : 'Admin mencatat konfirmasi barang sampai dari ekspedisi.'
                    );

                    break;

                case 'terima':
                    $pesanan->update([
                        'status_pesanan' => 'Selesai',
                    ]);

                    $this->ubah(
                        $pengiriman,
                        $pelaku,
                        Pengiriman::DITERIMA,
                        [
                            'status_pengiriman' => 'Selesai',
                            'waktu_selesai' => now(),
                        ]
                    );

                    break;

                case 'kendala':
                    $pengiriman->kendala()->create([
                        'pelapor_id' => $pelaku->id,
                        'peran_pelapor' => 'Pelanggan',
                        'catatan' => $data['catatan'],
                        'dilaporkan_at' => now(),
                    ]);

                    break;

                case 'tindak-lanjut':
                    $aktif->update([
                        'penyelesai_id' => $pelaku->id,
                        'penyelesaian' => $data['penyelesaian'],
                        'diselesaikan_at' => now(),
                    ]);

                    break;
            }
        }, 3);
    }

    public function ubah(
        Pengiriman $pengiriman,
        ?User $pelaku,
        string $tahap,
        array $atribut,
        ?string $catatan = null
    ): void {
        $lama = $pengiriman->tahap();

        $pengiriman->forceFill(
            $atribut + ['tahap_pengiriman' => $tahap]
        )->save();

        $pengiriman->riwayat()->create([
            'pelaku_id' => $pelaku?->id,
            'status_lama' => $lama,
            'status_baru' => $tahap,
            'catatan' => $catatan,
            'terjadi_at' => now(),
        ]);
    }

    private function tolak(string $pesan): never
    {
        throw ValidationException::withMessages([
            'pengiriman' => $pesan,
        ]);
    }
}
