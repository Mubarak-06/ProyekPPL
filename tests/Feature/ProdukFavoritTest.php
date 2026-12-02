<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Tests\PelangganTestCase;

class ProdukFavoritTest extends PelangganTestCase
{
    public function test_pelanggan_dapat_menambahkan_produk_favorit(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $this->actingAs($data['user'])
            ->withSession(['keranjang' => [$id => 2]]);

        $this->post(route('pelanggan.keranjang.favorit', $id), [
            'favorit' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('produk_favorit', [
            'user_id' => $data['user']->id,
            'produk_id' => $id,
        ]);

        $this->get('/keranjang')
            ->assertOk()
            ->assertSee('bi-heart-fill');
    }

    public function test_pelanggan_dapat_membatalkan_favorit_tanpa_menghapus_produk(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])
            ->withSession(['keranjang' => [$id => 2]]);

        $this->post(route('pelanggan.keranjang.favorit', $id), [
            'favorit' => 0,
        ])->assertRedirect()->assertSessionHas('keranjang.'.$id, 2);

        $this->assertDatabaseMissing('produk_favorit', [
            'user_id' => $data['user']->id,
            'produk_id' => $id,
        ]);
    }

    public function test_produk_favorit_tidak_terduplikasi(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $this->actingAs($data['user'])
            ->withSession(['keranjang' => [$id => 1]]);

        for ($i = 0; $i < 2; $i++) {
            $this->post(route('pelanggan.keranjang.favorit', $id), [
                'favorit' => 1,
            ])->assertRedirect()->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('produk_favorit', 1);
    }

    public function test_tamu_tidak_dapat_menyimpan_favorit(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $this->withSession(['keranjang' => [$id => 1]])
            ->post(route('pelanggan.keranjang.favorit', $id), [
                'favorit' => 1,
            ])->assertRedirect('/login');

        $this->assertDatabaseCount('produk_favorit', 0);
    }

    public function test_favorit_terpisah_antar_akun(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;
        $lain = User::factory()->create();

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($lain)
            ->withSession(['keranjang' => [$id => 1]]);

        $this->get('/keranjang')
            ->assertOk()
            ->assertViewHas('favorit', []);

        $this->post(route('pelanggan.keranjang.favorit', $id), [
            'favorit' => 0,
        ])->assertRedirect();

        $this->assertDatabaseHas('produk_favorit', [
            'user_id' => $data['user']->id,
            'produk_id' => $id,
        ]);

        $this->assertDatabaseMissing('produk_favorit', [
            'user_id' => $lain->id,
            'produk_id' => $id,
        ]);
    }

    public function test_favorit_muncul_kembali_saat_session_keranjang_kosong(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])
            ->withSession([
                'keranjang' => [],
                'keranjang_pilihan' => [],
            ]);

        $this->get('/keranjang')
            ->assertOk()
            ->assertSee('bi-heart-fill')
            ->assertSessionHas('keranjang.'.$id, 1)
            ->assertSessionHas('keranjang_pilihan', [])
            ->assertViewHas('subtotalPilihan', 0);
    }

    public function test_hapus_produk_juga_menghapus_status_favorit(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])
            ->withSession(['keranjang' => [$id => 1]]);

        $this->delete('/keranjang/'.$id)
            ->assertRedirect()
            ->assertSessionMissing('keranjang.'.$id);

        $this->assertDatabaseCount('produk_favorit', 0);

        $this->get('/keranjang')
            ->assertOk()
            ->assertSessionMissing('keranjang.'.$id);
    }

    public function test_hapus_terpilih_juga_menghapus_status_favorit(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])
            ->withSession(['keranjang' => [$id => 1]]);

        $this->post('/keranjang/pilihan', [
            'pilihan' => [$id],
            'aksi' => 'hapus',
        ])->assertRedirect()
            ->assertSessionMissing('keranjang.'.$id);

        $this->assertDatabaseCount('produk_favorit', 0);

        $this->get('/keranjang')
            ->assertOk()
            ->assertSessionMissing('keranjang.'.$id);
    }

    public function test_checkout_mempertahankan_favorit_dan_menghapus_produk_biasa(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $biasa = Produk::create([
            'kode_barang' => 'UJI-002',
            'nama_produk' => 'Produk Biasa',
            'kategori_id' => 1,
            'satuan_id' => 1,
            'berat' => 1,
            'harga' => 1000,
            'stok' => 10,
        ]);

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [
                $id => 3,
                $biasa->id => 2,
            ],
            'keranjang_pilihan' => [$id, $biasa->id],
        ]);

        $this->post('/checkout', $this->formCheckout())
            ->assertRedirect('/pesanan/1/pembayaran')
            ->assertSessionHas('keranjang.'.$id, 1)
            ->assertSessionMissing('keranjang.'.$biasa->id)
            ->assertSessionHas('keranjang_pilihan', []);

        $this->assertDatabaseHas('produk_favorit', [
            'user_id' => $data['user']->id,
            'produk_id' => $id,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'produk_id' => $id,
            'jumlah' => 3,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'produk_id' => $biasa->id,
            'jumlah' => 2,
        ]);

        $this->assertSame(7, $data['produk']->fresh()->stok);
        $this->assertSame(8, $biasa->fresh()->stok);

        $this->get('/keranjang')
            ->assertOk()
            ->assertViewHas('subtotalPilihan', 0);
    }

    public function test_checkout_gagal_tidak_mengubah_favorit_dan_keranjang(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$id => 3],
            'keranjang_pilihan' => [$id],
        ]);

        $form = $this->formCheckout();

        $data['produk']->update(['stok' => 1]);

        $this->post('/checkout', $form)
            ->assertSessionHasErrors('keranjang')
            ->assertSessionHas('keranjang.'.$id, 3)
            ->assertSessionHas('keranjang_pilihan', [$id]);

        $this->assertDatabaseCount('pesanan', 0);

        $this->assertDatabaseHas('produk_favorit', [
            'user_id' => $data['user']->id,
            'produk_id' => $id,
        ]);

        $this->assertSame(1, $data['produk']->fresh()->stok);
    }

    public function test_checkout_favorit_berulang_tidak_membuat_pesanan_ganda(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$id => 3],
            'keranjang_pilihan' => [$id],
        ]);

        $form = $this->formCheckout();

        $this->post('/checkout', $form)
            ->assertRedirect('/pesanan/1/pembayaran');

        $this->post('/checkout', $form)
            ->assertRedirect('/pesanan/1/pembayaran')
            ->assertSessionHas('keranjang.'.$id, 1)
            ->assertSessionHas('keranjang_pilihan', []);

        $this->assertDatabaseCount('pesanan', 1);
        $this->assertDatabaseCount('produk_favorit', 1);
        $this->assertSame(7, $data['produk']->fresh()->stok);
    }

    public function test_beli_sekarang_tidak_mengubah_keranjang_favorit(): void
    {
        $data = $this->dataBelanja();
        $id = $data['produk']->id;

        $data['user']->produkFavorit()->attach($id);

        $this->actingAs($data['user'])->withSession([
            'keranjang' => [$id => 4],
            'keranjang_pilihan' => [],
        ]);

        $this->post('/keranjang/'.$id, [
            'jumlah' => 2,
            'beli' => 1,
        ])->assertRedirect();

        $draft = session('checkout_langsung');

        $form = $this->formCheckout(
            '/checkout?langsung='.$draft['token']
        );

        $this->post('/checkout', $form)
            ->assertRedirect('/pesanan/1/pembayaran')
            ->assertSessionMissing('checkout_langsung')
            ->assertSessionHas('keranjang.'.$id, 4)
            ->assertSessionHas('keranjang_pilihan', []);

        $this->assertDatabaseHas('detail_pesanan', [
            'produk_id' => $id,
            'jumlah' => 2,
        ]);

        $this->assertDatabaseCount('produk_favorit', 1);
        $this->assertSame(8, $data['produk']->fresh()->stok);
    }
}