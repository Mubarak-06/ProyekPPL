<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Services\AlurPengiriman;
use Illuminate\Http\Request;

class OperasionalPengirimanController extends Controller
{
    public function ubah(Request $request, int $id, AlurPengiriman $alur)
    {
        abort_unless(AlurPengiriman::tersedia(), 503);

        $aktor = $request->user();

        $target = Pengiriman::query()
            ->when(
                !$aktor->is_admin,
                fn ($q) => $q->whereHas(
                    'pesanan',
                    fn ($pesanan) => $pesanan->where('user_id', $aktor->id)
                )
            )
            ->findOrFail($id);

        $aksi = $request->route('aksi');

        $data = $request->validate(match ($aksi) {
            'siapkan', 'sampai-ekspedisi', 'terima' => [],

            'kirim-ekspedisi' => [
                'simulasi' => 'required|boolean',
                'nomor_resi' => [
                    'nullable',
                    'required_if:simulasi,0',
                    'string',
                    'max:100',
                    'regex:/\A[A-Za-z0-9-]{5,100}\z/',
                ],
            ],

            'kendala' => [
                'catatan' => 'required|string|max:1000',
            ],

            'tindak-lanjut' => [
                'kendala_id' => 'required|integer|min:1',
                'penyelesaian' => 'required|string|max:1000',
            ],

            default => abort(404),
        });

        $alur->jalankan($aktor, $target, $aksi, $data);

        return back()->with(
            'success',
            'Informasi pengiriman berhasil diperbarui.'
        );
    }
}
