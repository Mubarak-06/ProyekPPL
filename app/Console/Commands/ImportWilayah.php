<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ImportWilayah extends Command
{
    protected $signature = 'wilayah:import {--dry-run}';

    protected $description = 'Import wilayah Indonesia tanpa mengganti ID lama';

    public function handle(): int
    {
        $path = database_path('data/wilayah.csv');

        if (!is_file($path)) {
            $this->error('File wilayah.csv tidak ditemukan.');

            return self::FAILURE;
        }

        $file = fopen($path, 'r');

        if (!$file) {
            return self::FAILURE;
        }

        $data = [[], [], [], []];

        $tabel = [
            'provinsi',
            'kota',
            'kecamatan',
            'kelurahan',
        ];

        try {
            while (($row = fgetcsv($file, 0, ',', '"', '')) !== false) {
                $kode = trim(str_replace("\xEF\xBB\xBF", '', $row[0] ?? ''));
                $nama = trim($row[1] ?? '');

                if (strtolower($kode) === 'kode') {
                    continue;
                }

                if (!preg_match('/^(?:\d{2}|\d{2}\.\d{2}|\d{2}\.\d{2}\.\d{2}|\d{2}\.\d{2}\.\d{2}\.\d{4})$/', $kode)
                    || $nama === ''
                    || mb_strlen($nama) > 100) {
                    throw new RuntimeException('Data wilayah tidak valid: '.$kode);
                }

                $level = substr_count($kode, '.');

                if (isset($data[$level][$kode])) {
                    throw new RuntimeException('Kode duplikat: '.$kode);
                }

                $data[$level][$kode] = $nama;
            }
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        } finally {
            fclose($file);
        }

        if (count($data[0]) !== 38
            || count($data[1]) !== 514
            || count($data[2]) !== 7285
            || count($data[3]) !== 83762) {
            $this->error('Jumlah data tidak sesuai dataset. Import dibatalkan.');

            return self::FAILURE;
        }

        $peta = [];
        $hasil = [];

        DB::beginTransaction();

        try {
            foreach ($tabel as $level => $namaTabel) {
                $this->info('Memproses '.$namaTabel.'...');

                $kolomNama = 'nama_'.$namaTabel;
                $kolomInduk = $level > 0
                    ? $tabel[$level - 1].'_id'
                    : null;

                $lama = DB::table($namaTabel)->get();

                $berdasarkanKode = $lama
                    ->whereNotNull('kode_wilayah')
                    ->keyBy('kode_wilayah');

                $berdasarkanNama = $lama->keyBy(
                    fn ($item) => ($kolomInduk
                        ? $item->{$kolomInduk}
                        : 0).':'.$this->normalisasi($item->{$kolomNama})
                );

                $jumlahBaru = 0;
                $jumlahCocok = 0;
                $idCocok = [];
                $insert = [];

                foreach ($data[$level] as $kode => $nama) {
                    $kode = (string) $kode;
                    $indukId = 0;

                    if ($level > 0) {
                        $kodeInduk = substr($kode, 0, strrpos($kode, '.'));

                        $indukId = $peta[$kodeInduk] ?? null;

                        if (!$indukId) {
                            throw new RuntimeException(
                                'Wilayah induk tidak ditemukan: '.$kode
                            );
                        }
                    }

                    $kunci = $indukId.':'.$this->normalisasi($nama);

                    $item = $berdasarkanKode->get($kode)
                        ?? $berdasarkanNama->get($kunci);

                    if ($item) {
                        if (($kolomInduk && $item->{$kolomInduk} != $indukId)
                            || ($item->kode_wilayah !== null
                                && $item->kode_wilayah !== $kode)
                            || isset($idCocok[$item->id])) {
                            throw new RuntimeException(
                                'Konflik wilayah: '.$nama.' / '.$kode
                            );
                        }

                        if ($item->kode_wilayah !== $kode) {
                            DB::table($namaTabel)
                                ->where('id', $item->id)
                                ->update(['kode_wilayah' => $kode]);
                        }

                        $peta[$kode] = $item->id;
                        $idCocok[$item->id] = true;
                        $jumlahCocok++;

                        continue;
                    }

                    $nilai = [
                        $kolomNama => $nama,
                        'kode_wilayah' => $kode,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if ($kolomInduk) {
                        $nilai[$kolomInduk] = $indukId;
                    }

                    $insert[] = $nilai;
                    $jumlahBaru++;
                }

                foreach ($lama as $item) {
                    if (!isset($idCocok[$item->id])) {
                        throw new RuntimeException(
                            'Wilayah lama belum cocok: '
                            .$namaTabel.' ID '.$item->id.' '
                            .$item->{$kolomNama}
                        );
                    }
                }

                foreach (array_chunk($insert, 500) as $batch) {
                    DB::table($namaTabel)->insert($batch);
                }

                foreach (
                    DB::table($namaTabel)
                        ->whereNotNull('kode_wilayah')
                        ->select('id', 'kode_wilayah')
                        ->cursor() as $item
                ) {
                    $peta[$item->kode_wilayah] = $item->id;
                }

                $hasil[] = [
                    $namaTabel,
                    $jumlahCocok,
                    $jumlahBaru,
                    count($data[$level]),
                ];
            }

            $this->table(
                ['Tabel', 'Data cocok', 'Data baru', 'Total dataset'],
                $hasil
            );

            if ($this->option('dry-run')) {
                DB::rollBack();

                $this->info('Dry-run berhasil. Data wilayah tidak disimpan.');
            } else {
                DB::commit();

                $this->info('Import wilayah berhasil.');
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            DB::rollBack();

            $this->error($e->getMessage());
            $this->error('Import dibatalkan.');

            return self::FAILURE;
        }
    }

    private function normalisasi(string $nama): string
    {
        $nama = preg_replace('/\s+/u', ' ', trim($nama));

        return mb_strtolower($nama);
    }
}