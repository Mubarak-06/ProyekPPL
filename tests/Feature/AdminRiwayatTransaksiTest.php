<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PesananController;
use Tests\PelangganTestCase;

class AdminRiwayatTransaksiTest extends PelangganTestCase
{
    public function test_admin_melihat_riwayat_dan_detail_transaksi(): void
    {
        $data = $this->dataBelanja();
        $order = $this->legacyOrder($data);
        $bayar = $order->pembayaran;
        $bayar->forceFill(['status_pembayaran' => 'Berhasil', 'waktu_pembayaran' => now()])->save();
        $this->actingAs($this->akunAdmin());

        $list = $this->get(action([PembayaranController::class, 'index']))->assertOk()->assertViewIs('admin.pembayaran.index');
        $row = $list->viewData('pembayaran')->firstWhere('id', $bayar->id);
        $this->assertNotNull($row);
        $this->assertSame($order->kode_pesanan, $row->kode_pesanan);
        $this->assertSame($data['user']->email, $row->email_pelanggan);
        $this->assertSame('Berhasil', $row->status_pembayaran);
        $this->assertEquals(12500, $row->jumlah_pembayaran);

        $detail = $this->get(action([PembayaranController::class, 'show'], [$bayar->id]))->assertOk()->assertViewIs('admin.pembayaran.show')->viewData('pembayaran');
        $this->assertSame($order->kode_pesanan, $detail->kode_pesanan);
        $this->assertEquals(2500, $detail->subtotal);
        $this->assertEquals(10000, $detail->ongkos_kirim);
        $this->assertEquals(12500, $detail->total_pembayaran);
        $orders = $this->get(action([PesananController::class, 'index']))->assertOk()->viewData('pesanan');
        $this->assertTrue($orders->contains('id', $order->id));
        $this->assertDatabaseHas('pembayaran', ['id' => $bayar->id, 'status_pembayaran' => 'Berhasil']);
    }

    public function test_riwayat_transaksi_admin_tidak_dapat_diakses_pelanggan(): void
    {
        $data = $this->dataBelanja();
        $order = $this->legacyOrder($data);
        $this->actingAs($data['user']);
        $this->get(action([PembayaranController::class, 'index']))->assertForbidden();
        $this->get(action([PembayaranController::class, 'show'], [$order->pembayaran->id]))->assertForbidden();
        $this->get(action([PesananController::class, 'index']))->assertForbidden();
    }
}
