<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LaporanController;
use Illuminate\Support\Facades\DB;
use Tests\PelangganTestCase;

class AdminLaporanTest extends PelangganTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Compatibility shim for the sole DATE_FORMAT pattern used by this
        // controller. This is not a test of the native MariaDB function.
        $connection = DB::connection();
        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
        $connection->getPdo()->sqliteCreateFunction('DATE_FORMAT', static function ($date, $format) {
            if ($format !== '%Y-%m') {
                throw new \InvalidArgumentException('Unsupported test DATE_FORMAT pattern');
            }
            return $date === null ? null : substr((string) $date, 0, 7);
        }, 2);
    }

    private function siapkanLaporan(): array
    {
        $data = $this->dataBelanja();
        $paid = $this->legacyOrder($data);
        $paid->forceFill(['created_at' => '2026-12-02 10:00:00', 'status_pesanan' => 'Selesai'])->save();
        $paid->pembayaran->forceFill(['status_pembayaran' => 'Berhasil', 'waktu_pembayaran' => '2026-12-02 11:00:00'])->save();

        $unpaid = $paid->replicate();
        $unpaid->forceFill(['kode_pesanan' => 'UJI-LAPORAN-MENUNGGU', 'created_at' => '2026-12-02 12:00:00', 'status_pesanan' => 'Menunggu'])->save();
        $unpaid->detailPesanan()->create([
            'produk_id' => $data['produk']->id,
            'nama_produk' => $data['produk']->nama_produk,
            'harga_satuan' => 1250, 'jumlah' => 2, 'subtotal' => 2500,
        ]);
        $unpaid->pembayaran()->create(['metode_pembayaran' => 'Transfer Bank', 'jumlah_pembayaran' => 12500, 'status_pembayaran' => 'Menunggu']);
        $kategoriLain = DB::table('kategori')->insertGetId(['nama_kategori' => 'Kategori Tanpa Penjualan']);
        $this->actingAs($this->akunAdmin());
        return ['kategori' => $data['produk']->kategori_id, 'kategoriLain' => $kategoriLain];
    }

    private function urlLaporan(string $method, array $params = []): string
    {
        return action([LaporanController::class, $method], $params);
    }

    private function periode(): array
    {
        return ['tanggal_awal' => '2026-12-01', 'tanggal_akhir' => '2026-12-03'];
    }

    public function test_laporan_menghitung_penjualan_berhasil_dan_filter_periode_kategori(): void
    {
        $data = $this->siapkanLaporan();
        $response = $this->get($this->urlLaporan('index', $this->periode()))->assertOk()->assertViewIs('admin.laporan.index');
        $this->assertEquals(2, $response->viewData('jumlahPesanan'));
        $this->assertEquals(1, $response->viewData('pesananSelesai'));
        $this->assertEquals(2500, $response->viewData('totalPenjualan'));
        $this->assertEquals(2, $response->viewData('produkTerjual'));
        $this->assertEquals(2, $response->viewData('produkTerlaris')->first()->jumlah_terjual);
        $this->assertEquals(2500, $response->viewData('penjualanKategori')->sum('total_penjualan'));
        $this->assertEquals(2500, $response->viewData('grafikPenjualan')->sum('total'));
        $bulan = $response->viewData('ringkasanBulanan')->first();
        $this->assertEquals(2, $bulan->jumlah_pesanan);
        $this->assertEquals(2, $bulan->produk_terjual);
        $this->assertEquals(2500, $bulan->total_penjualan);

        $filter = $this->get($this->urlLaporan('index', $this->periode() + ['kategori_id' => $data['kategoriLain']]))->assertOk();
        $this->assertEquals(0, $filter->viewData('totalPenjualan'));
        $this->assertEquals(0, $filter->viewData('jumlahPesanan'));
        $outside = $this->get($this->urlLaporan('index', ['tanggal_awal' => '2026-11-01', 'tanggal_akhir' => '2026-11-30']))->assertOk();
        $this->assertEquals(0, $outside->viewData('totalPenjualan'));
        $this->assertEquals(0, $outside->viewData('jumlahPesanan'));
    }

    public function test_laporan_menolak_periode_terbalik(): void
    {
        $this->actingAs($this->akunAdmin());
        $this->get($this->urlLaporan('index', ['tanggal_awal' => '2026-12-03', 'tanggal_akhir' => '2026-12-01']))->assertSessionHasErrors('tanggal_akhir');
    }

    public function test_admin_dapat_mengunduh_laporan_pdf(): void
    {
        $this->siapkanLaporan();
        $this->get($this->urlLaporan('exportPdf', $this->periode()))->assertOk()->assertDownload('Laporan_Penjualan_2026-12-01_sampai_2026-12-03.pdf');
    }

    public function test_admin_dapat_mengunduh_laporan_excel(): void
    {
        $this->siapkanLaporan();
        $this->get($this->urlLaporan('exportExcel', $this->periode()))->assertOk()->assertDownload('Laporan_Penjualan_2026-12-01_sampai_2026-12-03.xlsx');
    }
}
