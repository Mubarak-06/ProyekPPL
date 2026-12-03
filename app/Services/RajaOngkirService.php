<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RajaOngkirService
{
    private function client(): PendingRequest
    {
        $key = config('services.rajaongkir.key');

        if (empty($key)) {
            throw new RuntimeException(
                'API Key RajaOngkir belum dikonfigurasi.'
            );
        }

        return Http::baseUrl(
            rtrim(config('services.rajaongkir.base_url'), '/')
        )
            ->withHeaders([
                'key' => $key,
            ])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(
                (int) config('services.rajaongkir.timeout', 20)
            );
    }

    public function cariTujuan(
        string $keyword,
        int $limit = 20,
        int $offset = 0
    ): array {
        $keyword = trim($keyword);

        if (mb_strlen($keyword) < 3) {
            throw new RuntimeException(
                'Kata kunci wilayah minimal 3 karakter.'
            );
        }

        $limit = max(1, min($limit, 50));
        $offset = max(0, $offset);

        $cacheKey = 'rajaongkir:tujuan:' . hash(
            'sha256',
            json_encode([
                mb_strtolower($keyword),
                $limit,
                $offset,
            ])
        );

        return Cache::remember(
            $cacheKey,
            now()->addDays(7),
            function () use ($keyword, $limit, $offset) {
                $response = $this->client()->get(
                    'destination/domestic-destination',
                    [
                        'search' => $keyword,
                        'limit' => $limit,
                        'offset' => $offset,
                    ]
                );

                return $this->ambilData($response);
            }
        );
    }

    public function cekOngkir(
        int $destination,
        int $beratGram
    ): array {
        return $this->kutipanOngkir(
            $destination,
            $beratGram
        )['tarif'];
    }

    public function kutipanOngkir(
        int $destination,
        int $beratGram
    ): array {
        $origin = (int) config(
            'services.rajaongkir.origin_id'
        );

        if ($origin <= 0) {
            throw new RuntimeException(
                'Lokasi asal pengiriman belum dikonfigurasi.'
            );
        }

        if ($destination <= 0 || $beratGram <= 0) {
            throw new RuntimeException(
                'Tujuan atau berat pengiriman tidak valid.'
            );
        }

        $couriers = config('services.rajaongkir.couriers');

        $cacheKey = 'rajaongkir:ongkir:v3:' . hash(
            'sha256',
            json_encode([
                config('services.rajaongkir.base_url'),
                $origin,
                $destination,
                $beratGram,
                $couriers,
            ])
        );

        $kutipan = Cache::remember(
            $cacheKey,
            900,
            function () use ($origin, $destination, $beratGram, $couriers) {
                $response = $this->client()
                    ->asForm()
                    ->post('calculate/domestic-cost', [
                        'origin' => $origin,
                        'destination' => $destination,
                        'weight' => $beratGram,
                        'courier' => $couriers,
                        'price' => 'lowest',
                    ]);

                $data = $this->ambilData($response);

                $tarif = collect($data)
                    ->filter(function ($item) {
                        return is_array($item)
                            && !empty($item['code'])
                            && !empty($item['service'])
                            && in_array(
                                strtolower($item['code']) . ':'
                                . strtoupper($item['service']),
                                ['jnt:EZ', 'jne:REG', 'jne:YES'],
                                true
                            )
                            && filter_var(
                                $item['cost'] ?? null,
                                FILTER_VALIDATE_INT
                            ) !== false
                            && (int) $item['cost'] > 0;
                    })
                    ->map(function ($item) {
                        return [
                            'nama' => (string) (
                                $item['name'] ?? $item['code']
                            ),
                            'kode' => strtolower($item['code']),
                            'layanan' => strtoupper($item['service']),
                            'deskripsi' => (string) (
                                $item['description'] ?? ''
                            ),
                            'ongkir' => (int) $item['cost'],
                            'estimasi' => (string) (
                                $item['etd'] ?? '-'
                            ),
                        ];
                    })
                    ->sortBy('ongkir')
                    ->values()
                    ->all();

                return [
                    'tarif' => $tarif,
                    'akhir' => now()->addMinutes(15)->timestamp,
                ];
            }
        );

        if ($kutipan['akhir'] <= now()->timestamp) {
            Cache::forget($cacheKey);

            throw new RuntimeException(
                'Tarif sudah kedaluwarsa. Silakan cek ongkir kembali.'
            );
        }

        return $kutipan;
    }

    public function petakanTujuan(
        object $wilayah,
        string $kodePos
    ): int {
        $hasil = $this->cariTujuan($kodePos, 50);

        $cocok = collect($hasil)
            ->filter(function ($item) use ($wilayah, $kodePos) {
                return !empty($item['id'])
                    && (string) ($item['zip_code'] ?? '') === $kodePos
                    && $this->normalisasiWilayah(
                        $item['subdistrict_name'] ?? ''
                    ) === $this->normalisasiWilayah(
                            $wilayah->nama_kelurahan
                        )
                    && $this->normalisasiWilayah(
                        $item['district_name'] ?? ''
                    ) === $this->normalisasiWilayah(
                            $wilayah->nama_kecamatan
                        )
                    && $this->normalisasiWilayah(
                        $item['city_name'] ?? '',
                        true
                    ) === $this->normalisasiWilayah(
                            $wilayah->nama_kota,
                            true
                        )
                    && $this->normalisasiWilayah(
                        $item['province_name'] ?? ''
                    ) === $this->normalisasiWilayah(
                            $wilayah->nama_provinsi
                        );
            })
            ->pluck('id')
            ->unique()
            ->values();

        if ($cocok->count() !== 1) {
            throw new RuntimeException(
                'Tujuan pengiriman belum dapat dicocokkan. '
                . 'Periksa wilayah dan kode pos alamat Anda.'
            );
        }

        return (int) $cocok->first();
    }

    private function normalisasiWilayah(
        string $nama,
        bool $kota = false
    ): string {
        $nama = mb_strtoupper(trim($nama));

        $nama = str_replace('SEI/SUNGAI', 'SUNGAI', $nama);

        if ($kota) {
            $nama = preg_replace(
                '/^(KOTA ADMINISTRASI|KOTA|KABUPATEN|KAB\.?)\s+/u',
                '',
                $nama
            );
        }

        $nama = preg_replace('/[^\p{L}\p{N}]/u', '', $nama);

        $alias = [
            'DAERAHKHUSUSIBUKOTAJAKARTA' => 'DKIJAKARTA',
        ];

        return $alias[$nama] ?? $nama;
    }

    private function ambilData(
        \Illuminate\Http\Client\Response $response
    ): array {
        if (!$response->successful()) {
            throw new RuntimeException(
                'RajaOngkir gagal merespons. HTTP '
                . $response->status()
            );
        }

        $json = $response->json();

        if (
            (int) data_get($json, 'meta.code') !== 200
            || !is_array(data_get($json, 'data'))
        ) {
            throw new RuntimeException(
                'Respons RajaOngkir tidak valid atau data tidak tersedia.'
            );
        }

        return $json['data'];
    }
}