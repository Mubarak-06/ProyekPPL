<?php

namespace Tests\Feature;

use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\PelangganTestCase;

class AlurPengirimanTest extends PelangganTestCase
{
    public function test_alur_ekspedisi_simulasi_dengan_kendala(): void
    {
        config(['services.rajaongkir.simulasi_pengiriman' => true]);

        $data = $this->dataBelanja();
        $pelanggan = $data['user'];
        $pesanan = $this->legacyOrder($data);
        $kirim = $pesanan->pengiriman;
        $admin = $this->akunAdmin();
        $orangLain = User::factory()->create();

        $kirim->forceFill([
            'ekspedisi' => 'JNT',
            'layanan_ekspedisi' => 'EZ',
            'berat_gram' => 100,
            'rajaongkir_origin_id' => 3632,
            'rajaongkir_destination_id' => 999001,
        ])->save();

        $pesanan->pembayaran->forceFill([
            'gateway' => 'midtrans',
        ])->save();

        $this->actingAs($admin)
            ->patch(route('admin.pesanan.updateStatus', $pesanan), [
                'status_pesanan' => 'Diproses',
            ])->assertSessionHas('error');

        $this->post(route('admin.pengiriman.siapkan', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $this->assertSame('Menunggu', $pesanan->fresh()->status_pesanan);

        $pesanan->pembayaran->forceFill([
            'status_pembayaran' => 'Berhasil',
            'midtrans_transaction_id' => 'verified-test',
            'midtrans_status' => 'settlement',
            'waktu_pembayaran' => now(),
        ])->save();

        $bayarSebelum = $pesanan->pembayaran->fresh()->getAttributes();
        $stokSebelum = $data['produk']->fresh()->stok;

        $this->patch(route('admin.pesanan.updateStatus', $pesanan), [
            'status_pesanan' => 'Diproses',
        ])->assertSessionHas('success');

        $this->assertSame(Pengiriman::DISIAPKAN, $kirim->fresh()->tahap());

        $this->get(route('admin.pengiriman.show', $kirim))
            ->assertOk()
            ->assertSee('Barang Siap Dikirim');

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 1,
        ])->assertSessionHasErrors('pengiriman');

        $this->post(route('admin.pengiriman.siapkan', $kirim))
            ->assertSessionHasNoErrors();

        $this->assertSame(Pengiriman::SIAP, $kirim->fresh()->tahap());

        $this->post(route('admin.pengiriman.siapkan', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $this->patch(route('admin.pesanan.updateStatus', $pesanan), [
            'status_pesanan' => 'Dikirim',
        ])->assertSessionHasErrors('status_pesanan');

        $this->actingAs($pelanggan)
            ->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
                'simulasi' => 1,
            ])->assertForbidden();

        $this->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $case = $pesanan->pembayaran->rekonsiliasiAktif()->create([
            'midtrans_order_id' => 'uji-pengiriman',
            'status_penanganan' => 'menunggu',
            'midtrans_transaction_id' => 'verified-test',
            'status_transaksi' => 'refund',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
                'simulasi' => 1,
            ])->assertSessionHasErrors('pengiriman');

        $this->assertSame(Pengiriman::SIAP, $kirim->fresh()->tahap());

        $case->forceFill([
            'status_penahanan' => 'dilepas',
        ])->save();

        $token = Str::random(40);

        $this->app['env'] = 'local';

        try {
            $this->withSession(['_token' => $token])
                ->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
                    'simulasi' => 1,
                ])->assertStatus(419);

            $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
                '_token' => $token,
                'simulasi' => 1,
            ])->assertSessionHasNoErrors();
        } finally {
            $this->app['env'] = 'testing';
        }

        $kirim->refresh();

        $this->assertSame(Pengiriman::PERJALANAN, $kirim->tahap());
        $this->assertSame('Dikirim', $pesanan->fresh()->status_pesanan);
        $this->assertTrue($kirim->simulasi_pengiriman);
        $this->assertStringStartsWith('SIM-JNT-', $kirim->nomor_resi);
        $this->assertNotNull($kirim->waktu_dikirim);

        $resi = $kirim->nomor_resi;

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 1,
        ])->assertSessionHasErrors('pengiriman');

        $this->assertSame($resi, $kirim->fresh()->nomor_resi);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.pesanan.show', $pesanan))
            ->assertOk()
            ->assertSee('Dalam Perjalanan')
            ->assertSee($resi);

        $this->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $this->actingAs($admin)
            ->post(route('admin.pengiriman.sampai-ekspedisi', $kirim))
            ->assertSessionHasNoErrors();

        $this->assertSame(Pengiriman::SAMPAI, $kirim->fresh()->tahap());

        $this->post(route('admin.pengiriman.sampai-ekspedisi', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $this->actingAs($orangLain)
            ->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertNotFound();

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.pengiriman.kendala', $kirim), [
                'catatan' => 'Jumlah barang kurang',
            ])->assertSessionHasNoErrors();

        $this->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $kendala = $kirim->kendala()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.pesanan.updateStatus', $pesanan), [
                'status_pesanan' => 'Selesai',
                'konfirmasi_penerimaan' => 1,
            ])->assertSessionHasErrors('status_pesanan');

        $this->post(route('admin.pengiriman.tindak-lanjut', $kirim), [
            'kendala_id' => $kendala->id,
            'penyelesaian' => 'Jumlah barang telah diperiksa',
        ])->assertSessionHasNoErrors();

        $this->assertNotNull($kendala->fresh()->diselesaikan_at);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasNoErrors();

        $this->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasErrors('pengiriman');

        $kirim->refresh();

        $this->assertSame('Selesai', $pesanan->fresh()->status_pesanan);
        $this->assertSame('Selesai', $kirim->status_pengiriman);
        $this->assertSame(Pengiriman::DITERIMA, $kirim->tahap());
        $this->assertDatabaseHas('pengiriman', [
            'id' => $kirim->id,
            'tahap_pengiriman' => Pengiriman::DITERIMA,
        ]);
        $this->assertNotNull($kirim->waktu_selesai);
        $this->assertSame($resi, $kirim->nomor_resi);

        $this->assertSame([
            Pengiriman::DISIAPKAN,
            Pengiriman::SIAP,
            Pengiriman::PERJALANAN,
            Pengiriman::SAMPAI,
            Pengiriman::DITERIMA,
        ], $kirim->riwayat()->pluck('status_baru')->all());

        $this->assertSame($stokSebelum, $data['produk']->fresh()->stok);
        $this->assertSame(
            $bayarSebelum,
            $pesanan->pembayaran->fresh()->getAttributes()
        );
    }










    public function test_pengiriman_ekspedisi_dengan_resi_aktual(): void
    {
        config(['services.rajaongkir.simulasi_pengiriman' => false]);

        $data = $this->dataBelanja();
        $pesanan = $this->legacyOrder($data);
        $kirim = $pesanan->pengiriman;
        $admin = $this->akunAdmin();

        $kirim->forceFill([
            'ekspedisi' => 'JNE',
            'layanan_ekspedisi' => 'REG',
            'berat_gram' => 100,
            'rajaongkir_origin_id' => 3632,
            'rajaongkir_destination_id' => 999001,
        ])->save();

        $pesanan->pembayaran->forceFill([
            'gateway' => 'midtrans',
            'status_pembayaran' => 'Berhasil',
            'midtrans_transaction_id' => 'aktual-verified-test',
            'midtrans_status' => 'settlement',
            'waktu_pembayaran' => now(),
        ])->save();

        $this->actingAs($admin)
            ->patch(route('admin.pesanan.updateStatus', $pesanan), [
                'status_pesanan' => 'Diproses',
            ])->assertSessionHas('success');

        $this->post(route('admin.pengiriman.siapkan', $kirim))
            ->assertSessionHasNoErrors();

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 0,
        ])->assertSessionHasErrors('nomor_resi');

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 0,
            'nomor_resi' => 'ABC',
        ])->assertSessionHasErrors('nomor_resi');

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 0,
            'nomor_resi' => 'SIM-JNE-123456',
        ])->assertSessionHasErrors('pengiriman');

        $this->assertSame(Pengiriman::SIAP, $kirim->fresh()->tahap());
        $this->assertNull($kirim->fresh()->nomor_resi);

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 0,
            'nomor_resi' => 'JNE-UJI-123456789',
        ])->assertSessionHasNoErrors();

        $kirim->refresh();

        $this->assertSame('JNE-UJI-123456789', $kirim->nomor_resi);
        $this->assertFalse($kirim->simulasi_pengiriman);
        $this->assertSame(Pengiriman::PERJALANAN, $kirim->tahap());

        $this->post(route('admin.pengiriman.sampai-ekspedisi', $kirim))
            ->assertSessionHasNoErrors();

        $this->actingAs($data['user'])
            ->post(route('pelanggan.pengiriman.terima', $kirim))
            ->assertSessionHasNoErrors();

        $this->assertSame('Selesai', $pesanan->fresh()->status_pesanan);
        $this->assertSame(Pengiriman::DITERIMA, $kirim->fresh()->tahap());
        $this->assertFalse($kirim->fresh()->simulasi_pengiriman);
    }

    public function test_simulasi_pengiriman_ditolak_jika_mode_nonaktif(): void
    {
        config(['services.rajaongkir.simulasi_pengiriman' => false]);

        $data = $this->dataBelanja();
        $pesanan = $this->legacyOrder($data);
        $kirim = $pesanan->pengiriman;

        $kirim->forceFill([
            'ekspedisi' => 'JNT',
            'layanan_ekspedisi' => 'EZ',
            'berat_gram' => 100,
            'rajaongkir_origin_id' => 3632,
            'rajaongkir_destination_id' => 999001,
        ])->save();

        $pesanan->pembayaran->forceFill([
            'gateway' => 'midtrans',
            'status_pembayaran' => 'Berhasil',
            'midtrans_transaction_id' => 'simulasi-disabled-test',
            'midtrans_status' => 'settlement',
            'waktu_pembayaran' => now(),
        ])->save();

        $this->actingAs($this->akunAdmin())
            ->patch(route('admin.pesanan.updateStatus', $pesanan), [
                'status_pesanan' => 'Diproses',
            ])->assertSessionHas('success');

        $this->post(route('admin.pengiriman.siapkan', $kirim))
            ->assertSessionHasNoErrors();

        $this->get(route('admin.pengiriman.show', $kirim))
            ->assertOk()
            ->assertDontSee('Buat Resi Simulasi');

        $riwayatSebelum = $kirim->riwayat()->count();

        $this->post(route('admin.pengiriman.kirim-ekspedisi', $kirim), [
            'simulasi' => 1,
        ])->assertSessionHasErrors('pengiriman');

        $kirim->refresh();

        $this->assertSame(Pengiriman::SIAP, $kirim->tahap());
        $this->assertSame('Diproses', $pesanan->fresh()->status_pesanan);
        $this->assertNull($kirim->nomor_resi);
        $this->assertNull($kirim->waktu_dikirim);
        $this->assertFalse($kirim->simulasi_pengiriman);
        $this->assertSame($riwayatSebelum, $kirim->riwayat()->count());
    }
}
