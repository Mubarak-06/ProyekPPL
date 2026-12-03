<?php

namespace Tests\Feature;

use App\Services\RajaOngkirService;
use RuntimeException;
use Tests\PelangganTestCase;

class RajaOngkirCheckoutTest extends PelangganTestCase
{
    public function test_checkout_tanpa_memilih_ekspedisi_ditolak(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        $this->get('/checkout')
            ->assertOk()
            ->assertViewHas('total', null)
            ->assertViewHas('token', null);

        $this->post('/checkout', [
            'checkout_token' => str_repeat('x', 40),
            'alamat_id' => $data['alamat'],
            'metode_pembayaran' => 'Transfer Bank',
        ])->assertSessionHasErrors('checkout');

        $this->assertBelumMemesan();
        $this->assertSame(10, $data['produk']->fresh()->stok);
    }

    public function test_manipulasi_nominal_ongkir_dari_form_diabaikan(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        $form = $this->formCheckout();

        $this->post('/checkout', $form + [
            'ongkos_kirim' => 1,
            'biaya_ongkir' => 1,
            'ongkir' => 1,
            'subtotal' => 1,
            'total_pembayaran' => 1,
        ])->assertSessionHasNoErrors()
            ->assertRedirect('/pesanan/1/pembayaran');

        $this->assertDatabaseHas('pesanan', [
            'subtotal' => 2500,
            'ongkos_kirim' => 10000,
            'total_pembayaran' => 12500,
        ]);

        $this->assertDatabaseHas('pembayaran', [
            'jumlah_pembayaran' => 12500,
        ]);

        $this->assertDatabaseHas('pengiriman', [
            'ongkos_kirim' => 10000,
        ]);

        $this->assertSame(8, $data['produk']->fresh()->stok);
    }

    public function test_id_kutipan_dan_indeks_layanan_tidak_valid_ditolak(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        $parameter = [
            'alamat_id' => $data['alamat'],
        ];

        $response = $this->post(
            route('pelanggan.checkout.ongkir', $parameter),
            $parameter
        )->assertOk();

        $kutipan = $response->viewData('kutipan');

        $this->assertIsArray($kutipan);
        $this->assertNotEmpty($response->viewData('daftarOngkir'));

        // ID kutipan palsu.
        $this->get(route('pelanggan.checkout', $parameter + [
            'layanan' => '0',
            'kutipan' => str_repeat('x', 40),
        ]))->assertOk()
            ->assertViewHas('token', null)
            ->assertViewHas('total', null);

        // Indeks layanan tidak tersedia.
        $this->get(route('pelanggan.checkout', $parameter + [
            'layanan' => '999',
            'kutipan' => $kutipan['id'],
        ]))->assertOk()
            ->assertViewHas('token', null)
            ->assertViewHas('total', null);

        // Indeks layanan negatif.
        $this->get(route('pelanggan.checkout', $parameter + [
            'layanan' => '-1',
            'kutipan' => $kutipan['id'],
        ]))->assertOk()
            ->assertViewHas('token', null)
            ->assertViewHas('total', null);

        $this->assertBelumMemesan();
        $this->assertSame(10, $data['produk']->fresh()->stok);

        // Kutipan dan layanan yang sah tetap dapat digunakan.
        $this->get(route('pelanggan.checkout', $parameter + [
            'layanan' => '0',
            'kutipan' => $kutipan['id'],
        ]))->assertOk()
            ->assertViewHas('total', 12500);
    }

    public function test_kegagalan_rajaongkir_tidak_mengizinkan_checkout(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        // Mendapatkan kutipan yang sah terlebih dahulu.
        $form = $this->formCheckout();

        // Simulasi layanan RajaOngkir tidak tersedia.
        $this->mock(RajaOngkirService::class)
            ->shouldReceive('petakanTujuan')
            ->once()
            ->andThrow(new RuntimeException('API tidak tersedia'));

        $parameter = [
            'alamat_id' => $data['alamat'],
        ];

        $this->post(
            route('pelanggan.checkout.ongkir', $parameter),
            $parameter
        )->assertOk()
            ->assertViewHas('total', null)
            ->assertViewHas('token', null)
            ->assertViewHas('daftarOngkir', []);

        // Token lama tidak boleh digunakan setelah cek ongkir gagal.
        $this->post('/checkout', $form)
            ->assertSessionHasErrors('checkout');

        $this->assertBelumMemesan();
        $this->assertSame(10, $data['produk']->fresh()->stok);
    }

    public function test_tarif_pecahan_tidak_dapat_membuat_pesanan(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        $form = $this->formCheckout();

        // Simulasi kutipan tersimpan dengan nominal tidak valid.
        $kunci = 'checkout_ringkasan_v2.keranjang';
        $ringkasan = session()->get($kunci);

        $this->assertIsArray($ringkasan);

        $pilihan = $ringkasan['kutipan']['pilihan'];

        $ringkasan['kutipan']['tarif'][$pilihan]['ongkir'] = '10000.50';

        $this->withSession([
            $kunci => $ringkasan,
        ]);

        $this->post('/checkout', $form)
            ->assertSessionHasErrors('checkout');

        $this->assertBelumMemesan();
        $this->assertSame(10, $data['produk']->fresh()->stok);
    }

    public function test_informasi_ekspedisi_disimpan_sesuai_kutipan(): void
    {
        $data = $this->dataBelanja();

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$data['produk']->id => 2],
        ]);

        $form = $this->formCheckout();

        $this->post('/checkout', $form)
            ->assertSessionHasNoErrors()
            ->assertRedirect('/pesanan/1/pembayaran');

        $this->assertDatabaseHas('pengiriman', [
            'pesanan_id' => 1,
            'ekspedisi' => 'JNT',
            'layanan_ekspedisi' => 'EZ',
            'ongkos_kirim' => 10000,
            'berat_gram' => 2,
            'rajaongkir_origin_id' => 3632,
            'rajaongkir_destination_id' => 999001,
            'nomor_resi' => null,
            'simulasi_pengiriman' => false,
            'status_pengiriman' => 'Menunggu',
        ]);

        $this->assertDatabaseHas('pembayaran', [
            'jumlah_pembayaran' => 12500,
        ]);

        $this->assertSame(8, $data['produk']->fresh()->stok);
    }

    private function assertBelumMemesan(): void
    {
        foreach ([
            'pesanan',
            'detail_pesanan',
            'pembayaran',
            'pengiriman',
        ] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }
}
