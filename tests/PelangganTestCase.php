<?php

namespace Tests;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\MidtransSnapService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Http;
abstract class PelangganTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Pengujian pelanggan hanya boleh memakai SQLite dalam memori.');
        }

        foreach (['kategori' => 'nama_kategori', 'material' => 'nama_material', 'satuan' => 'nama_satuan', 'provinsi' => 'nama_provinsi'] as $nama => $kolom) {
            Schema::create($nama, function (Blueprint $table) use ($kolom) {
                $table->id();
                $table->string($kolom);
                $table->timestamps();
            });
        }
        foreach (['kota' => 'provinsi', 'kecamatan' => 'kota', 'kelurahan' => 'kecamatan'] as $nama => $induk) {
            Schema::create($nama, function (Blueprint $table) use ($nama, $induk) {
                $table->id();
                $table->foreignId($induk . '_id')->constrained($induk);
                $table->string('nama_' . $nama);
                $table->timestamps();

                if ($nama === 'kelurahan') {
                    $table->unique(
                        ['kecamatan_id', 'nama_kelurahan'],
                        'kecamatan_id'
                    );
                } else {
                    $table->unique([
                        $induk . '_id',
                        'nama_' . $nama,
                    ]);
                }
            });
        }
        foreach (['material', 'satuan'] as $nama) {
            Schema::create('kategori_' . $nama, function (Blueprint $table) use ($nama) {
                $table->id();
                $table->foreignId('kategori_id')->constrained('kategori');
                $table->foreignId($nama . '_id')->constrained($nama);
                $table->timestamps();
            });
        }
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_produk');
            $table->foreignId('kategori_id')->constrained('kategori');
            $table->foreignId('material_id')->nullable()->constrained('material');
            $table->foreignId('satuan_id')->constrained('satuan');
            $table->string('ukuran')->nullable();
            $table->decimal('berat', 10, 2);
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('stok');
            $table->boolean('grosir_aktif')->default(false);
            $table->text('deskripsi')->nullable();
            $table->json('gambar')->nullable();
            $table->timestamps();
        });
        Schema::create('harga_grosir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->unsignedInteger('min_qty');
            $table->unsignedInteger('max_qty')->nullable();
            $table->unsignedBigInteger('harga_satuan');
            $table->timestamps();
            $table->unique(['produk_id', 'min_qty']);
        });
        Schema::create('alamat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('nama_penerima', 100);
            $table->string('nomor_telepon', 20);
            $table->text('alamat_lengkap');
            $table->foreignId('kelurahan_id')->constrained('kelurahan');
            $table->string('kode_pos', 5);
            $table->timestamps();
        });
        Schema::create('ongkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelurahan_id')->unique()->constrained('kelurahan');
            $table->decimal('jarak_km', 6, 2);
            $table->decimal('biaya_ongkir', 12, 2);
            $table->timestamps();
        });

        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        config([
            'services.rajaongkir.key' => 'testing-key',
            'services.rajaongkir.base_url' => 'https://rajaongkir.test/api/v1',
            'services.rajaongkir.origin_id' => 3632,
            'services.rajaongkir.couriers' => 'jne:jnt',
            'services.rajaongkir.timeout' => 20,
        ]);

        Http::preventStrayRequests();

        Http::fake([
            'https://rajaongkir.test/api/v1/destination/domestic-destination*' =>
                Http::response([
                    'meta' => [
                        'code' => 200,
                        'status' => 'success',
                    ],
                    'data' => [
                        [
                            'id' => 999001,
                            'label' => 'KELURAHAN PENGUJIAN, KECAMATAN PENGUJIAN, PENGUJIAN, PROVINSI PENGUJIAN, 70234',
                            'province_name' => 'PROVINSI PENGUJIAN',
                            'city_name' => 'PENGUJIAN',
                            'district_name' => 'KECAMATAN PENGUJIAN',
                            'subdistrict_name' => 'KELURAHAN PENGUJIAN',
                            'zip_code' => '70234',
                        ],
                    ],
                ], 200),

            'https://rajaongkir.test/api/v1/calculate/domestic-cost' =>
                Http::response([
                    'meta' => [
                        'code' => 200,
                        'status' => 'success',
                    ],
                    'data' => [
                        [
                            'name' => 'J&T Express',
                            'code' => 'jnt',
                            'service' => 'EZ',
                            'description' => 'Reguler',
                            'cost' => 10000,
                            'etd' => '',
                        ],
                        [
                            'name' => 'Jalur Nugraha Ekakurir (JNE)',
                            'code' => 'jne',
                            'service' => 'REG',
                            'description' => 'Layanan Reguler',
                            'cost' => 12000,
                            'etd' => '2 day',
                        ],
                        [
                            'name' => 'Jalur Nugraha Ekakurir (JNE)',
                            'code' => 'jne',
                            'service' => 'YES',
                            'description' => 'Yakin Esok Sampai',
                            'cost' => 15000,
                            'etd' => '1 day',
                        ],
                    ],
                ], 200),
        ]);
        $this->partialMock(MidtransSnapService::class)
            ->shouldReceive('requestSnapToken')->andReturn(['status' => 'unknown'])->byDefault();
    }

    protected function akunAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    protected function dataBelanja(): array
    {
        DB::table('kategori')->insert(['id' => 1, 'nama_kategori' => 'Baut']);
        DB::table('satuan')->insert(['id' => 1, 'nama_satuan' => 'Pcs']);
        DB::table('provinsi')->insert(['id' => 1, 'nama_provinsi' => 'Provinsi Pengujian']);
        DB::table('kota')->insert(['id' => 1, 'provinsi_id' => 1, 'nama_kota' => 'Kota Pengujian']);
        DB::table('kecamatan')->insert(['id' => 1, 'kota_id' => 1, 'nama_kecamatan' => 'Kecamatan Pengujian']);
        DB::table('kelurahan')->insert(['id' => 1, 'kecamatan_id' => 1, 'nama_kelurahan' => 'Kelurahan Pengujian']);
        $user = User::factory()->create();
        $alamat = DB::table('alamat')->insertGetId([
            'user_id' => $user->id,
            'nama_penerima' => 'Penerima Pengujian',
            'nomor_telepon' => '081234567890',
            'alamat_lengkap' => 'Alamat Pengujian',
            'kelurahan_id' => 1,
            'kode_pos' => '70234',
        ]);
        $metode = DB::table('metode_pembayaran')->insertGetId([
            'jenis_metode' => 'transfer_bank',
            'nama_penyedia' => 'BCA',
            'status' => 'aktif',
            'nomor_rekening' => '1234567890',
            'nama_pemilik' => 'Pemilik Pengujian',
        ]);
        $produk = Produk::create([
            'kode_barang' => 'UJI-001',
            'nama_produk' => 'Baut Pengujian',
            'kategori_id' => 1,
            'satuan_id' => 1,
            'berat' => 1,
            'harga' => '1250.00',
            'stok' => 10,
        ]);

        return compact('user', 'alamat', 'metode', 'produk');
    }

    protected function legacyOrder(array $data): Pesanan
    {
        $this->actingAs($data['user']);
        $order = Pesanan::create([
            'kode_pesanan' => 'LEGACY-TEST',
            'user_id' => $data['user']->id,
            'alamat_id' => $data['alamat'],
            'subtotal' => 2500,
            'ongkos_kirim' => 10000,
            'total_pembayaran' => 12500,
            'status_pesanan' => 'Menunggu',
        ]);
        $order->detailPesanan()->create([
            'produk_id' => $data['produk']->id,
            'nama_produk' => $data['produk']->nama_produk,
            'harga_satuan' => 1250,
            'jumlah' => 2,
            'subtotal' => 2500,
        ]);
        $data['produk']->decrement('stok', 2);
        $order->pembayaran()->create([
            'metode_pembayaran' => 'Transfer Bank',
            'jumlah_pembayaran' => 12500,
            'status_pembayaran' => 'Menunggu',
        ])->forceFill(['metode_pembayaran_id' => $data['metode']])->save();
        $order->pengiriman()->create([
            'nama_penerima' => 'Penerima Pengujian',
            'nomor_telepon' => '081234567890',
            'alamat_pengiriman' => 'Alamat Pengujian',
            'ongkos_kirim' => 10000,
            'status_pengiriman' => 'Menunggu',
            'ekspedisi' => 'JNT',
            'layanan_ekspedisi' => 'EZ',
            'estimasi_ekspedisi' => null,
            'berat_gram' => 2,
            'rajaongkir_origin_id' => 3632,
            'rajaongkir_destination_id' => 999001,
            'simulasi_pengiriman' => false,
        ]);

        return $order;
    }

    protected function formCheckout(
        string $url = '/checkout',
        string $metode = 'Transfer Bank'
    ): array {
        $checkout = $this->get($url)->assertOk();

        $alamatId = $checkout->viewData('alamatDipilih')->id;
        $langsung = $checkout->viewData('langsung');

        $parameter = [
            'alamat_id' => $alamatId,
        ];

        if ($langsung !== null) {
            $parameter['langsung'] = $langsung;
        }

        // Cek ongkir hanya jika ringkasan belum memiliki token.
        if (!is_string($checkout->viewData('token'))) {
            $hasilOngkir = $this->post(
                route('pelanggan.checkout.ongkir', $parameter),
                ['alamat_id' => $alamatId]
            )->assertOk();

            $daftarOngkir = $hasilOngkir->viewData('daftarOngkir');
            $kutipan = $hasilOngkir->viewData('kutipan');

            $this->assertNotEmpty($daftarOngkir);
            $this->assertIsArray($kutipan);
            $this->assertArrayHasKey('id', $kutipan);

            $checkout = $this->get(
                route('pelanggan.checkout', $parameter + [
                    'layanan' => '0',
                    'kutipan' => $kutipan['id'],
                ])
            )->assertOk();
        }

        $form = [
            'checkout_token' => $checkout->viewData('token'),
            'alamat_id' => $alamatId,
            'metode_pembayaran' => $metode,
        ];

        $this->assertIsString($form['checkout_token']);

        return $langsung !== null
            ? $form + ['langsung' => $langsung]
            : $form;
    }
}
