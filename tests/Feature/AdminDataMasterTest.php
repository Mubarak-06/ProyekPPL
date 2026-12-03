<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\DataMasterController;
use Illuminate\Support\Facades\DB;
use Tests\PelangganTestCase;

class AdminDataMasterTest extends PelangganTestCase
{
    // Resolve the existing route, including its actual PUT/PATCH method.
    private function master(string $method, array $data = [], array $parameters = [])
    {
        $action = DataMasterController::class . '@' . $method;
        $route = app('router')->getRoutes()->getByAction($action);
        $this->assertNotNull($route, 'Rute belum tersedia: ' . $action);

        return $this->call($route->methods()[0], action([DataMasterController::class, $method], $parameters), $data);
    }

    public function test_admin_mengelola_kategori_material_dan_satuan(): void
    {
        $this->actingAs($this->akunAdmin());
        $this->master('storeMaterial', ['nama_material' => 'Baja Uji'])->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $this->master('storeSatuan', ['nama_satuan' => 'Paket Uji'])->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $material = DB::table('material')->where('nama_material', 'Baja Uji')->value('id');
        $satuan = DB::table('satuan')->where('nama_satuan', 'Paket Uji')->value('id');
        $this->assertNotNull($material);
        $this->assertNotNull($satuan);

        $this->master('storeKategori', ['nama_kategori' => 'Kategori Uji', 'material_id' => [$material], 'satuan_id' => [$satuan]])
            ->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $kategori = DB::table('kategori')->where('nama_kategori', 'Kategori Uji')->value('id');
        $this->assertNotNull($kategori);
        $this->assertDatabaseHas('kategori_material', ['kategori_id' => $kategori, 'material_id' => $material]);
        $this->assertDatabaseHas('kategori_satuan', ['kategori_id' => $kategori, 'satuan_id' => $satuan]);

        $this->get(route('admin.data-master.index'))->assertOk()->assertSee('Kategori Uji')->assertSee('Baja Uji')->assertSee('Paket Uji');
        $this->master('updateKategori', ['nama_kategori' => 'Kategori Uji Baru', 'material_id' => [], 'satuan_id' => [$satuan]], [$kategori])
            ->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kategori', ['id' => $kategori, 'nama_kategori' => 'Kategori Uji Baru']);
        $this->assertDatabaseMissing('kategori_material', ['kategori_id' => $kategori, 'material_id' => $material]);
        $this->assertDatabaseHas('kategori_satuan', ['kategori_id' => $kategori, 'satuan_id' => $satuan]);

        $this->master('destroyKategori', [], [$kategori])->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('kategori', ['id' => $kategori]);
        $this->assertDatabaseMissing('kategori_satuan', ['kategori_id' => $kategori]);
        $this->master('destroyMaterial', [], [$material])->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $this->master('destroySatuan', [], [$satuan])->assertRedirect(route('admin.data-master.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('material', ['id' => $material]);
        $this->assertDatabaseMissing('satuan', ['id' => $satuan]);
    }

    public function test_data_master_menolak_duplikasi_dan_kategori_tanpa_satuan(): void
    {
        $this->actingAs($this->akunAdmin());
        $material = DB::table('material')->insertGetId(['nama_material' => 'Baja']);
        $satuan = DB::table('satuan')->insertGetId(['nama_satuan' => 'Pcs']);
        DB::table('kategori')->insert(['nama_kategori' => 'Baut']);

        $this->master('storeMaterial', ['nama_material' => 'Baja'])->assertSessionHasErrors('nama_material');
        $this->master('storeSatuan', ['nama_satuan' => 'Pcs'])->assertSessionHasErrors('nama_satuan');
        $this->master('storeKategori', ['nama_kategori' => 'Baut', 'material_id' => [$material], 'satuan_id' => [$satuan]])->assertSessionHasErrors('nama_kategori');
        $this->master('storeKategori', ['nama_kategori' => 'Mur', 'satuan_id' => []])->assertSessionHasErrors('satuan_id');
        $this->assertDatabaseCount('material', 1);
        $this->assertDatabaseCount('satuan', 1);
        $this->assertDatabaseCount('kategori', 1);
    }

    public function test_data_master_yang_digunakan_produk_tidak_dapat_dihapus(): void
    {
        $data = $this->dataBelanja();
        $produk = $data['produk'];
        $kategori = $produk->kategori_id;
        $satuan = $produk->satuan_id;
        $material = DB::table('material')->insertGetId(['nama_material' => 'Baja']);
        $produk->forceFill(['material_id' => $material])->save();
        DB::table('kategori_material')->insert(['kategori_id' => $kategori, 'material_id' => $material]);
        DB::table('kategori_satuan')->insert(['kategori_id' => $kategori, 'satuan_id' => $satuan]);
        $this->actingAs($this->akunAdmin());

        $this->master('destroyKategori', [], [$kategori])->assertSessionHasErrors('hapus_kategori');
        $this->master('destroyMaterial', [], [$material])->assertSessionHasErrors('hapus_material');
        $this->master('destroySatuan', [], [$satuan])->assertSessionHasErrors('hapus_satuan');
        $this->master('updateKategori', ['nama_kategori' => 'Baut', 'material_id' => [], 'satuan_id' => [$satuan]], [$kategori])->assertSessionHasErrors('material_id');
        $satuanLain = DB::table('satuan')->insertGetId(['nama_satuan' => 'Dus']);
        $this->master('updateKategori', ['nama_kategori' => 'Baut', 'material_id' => [$material], 'satuan_id' => [$satuanLain]], [$kategori])->assertSessionHasErrors('satuan_id');
        $this->assertDatabaseHas('produk', ['id' => $produk->id, 'kategori_id' => $kategori, 'material_id' => $material, 'satuan_id' => $satuan]);
        $this->assertDatabaseHas('kategori_material', ['kategori_id' => $kategori, 'material_id' => $material]);
        $this->assertDatabaseHas('kategori_satuan', ['kategori_id' => $kategori, 'satuan_id' => $satuan]);
    }
}
