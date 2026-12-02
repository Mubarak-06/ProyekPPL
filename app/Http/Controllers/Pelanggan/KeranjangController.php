<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    public function index(Request $request)
    {
        $keranjang = $request->session()->get('keranjang', []);
        $pilihan = $request->session()->get('keranjang_pilihan', array_keys($keranjang));
        $favorit = [];

        if ($request->user() && !$request->user()->is_admin) {
            $favorit = $request->user()
                ->produkFavorit()
                ->pluck('produk.id')
                ->map(fn($id) => (int) $id)
                ->all();

            foreach ($favorit as $id) {
                if (!isset($keranjang[$id])) {
                    $keranjang[$id] = 1;
                }
            }

            $request->session()->put('keranjang', $keranjang);
            $request->session()->put('keranjang_pilihan', $pilihan);
        }

        $produk = Produk::with('hargaGrosir')
            ->whereIn('id', array_keys($keranjang))
            ->get();

        $hargaProduk = $produk->mapWithKeys(
            fn($item) => [
                $item->id => $item->hargaUntukJumlah($keranjang[$item->id])
            ]
        );

        $subtotal = $hargaProduk->sum('subtotal');
        $produkHilang = count($keranjang) !== $produk->count();

        $subtotalPilihan = $produk->whereIn('id', $pilihan)
            ->sum(fn($item) => $hargaProduk[$item->id]['subtotal']);

        return view('pelanggan.keranjang', compact(
            'keranjang',
            'produk',
            'hargaProduk',
            'subtotal',
            'produkHilang',
            'pilihan',
            'subtotalPilihan',
            'favorit'
        ));
    }

    public function store(Request $request, Produk $produk)
    {
        $data = $request->validate(['jumlah' => 'required|integer|min:1|max:1000000']);

        if ($request->boolean('beli')) {
            $this->validasiStok($produk, $data['jumlah']);
            $token = Str::random(40);
            $request->session()->put('checkout_langsung', [
                'token' => $token,
                'produk_id' => $produk->id,
                'jumlah' => (int) $data['jumlah'],
            ]);

            return redirect()->route('pelanggan.checkout', ['langsung' => $token]);
        }

        $keranjang = $request->session()->get('keranjang', []);
        $jumlah = ($keranjang[$produk->id] ?? 0) + $data['jumlah'];
        $this->validasiStok($produk, $jumlah);
        $keranjang[$produk->id] = $jumlah;
        $request->session()->put('keranjang', $keranjang);
        if ($request->session()->has('keranjang_pilihan')) {
            $pilihan = $request->session()->get('keranjang_pilihan');
            $pilihan[] = $produk->id;
            $request->session()->put('keranjang_pilihan', array_values(array_unique($pilihan)));
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang.')->with('keranjang_ditambah', true);
    }

    public function pilih(Request $request)
    {
        $data = $request->validate([
            'pilihan' => 'nullable|array',
            'pilihan.*' => 'integer|min:1',
        ]);

        $keranjang = $request->session()->get('keranjang', []);

        $pilihan = array_values(array_intersect(
            array_keys($keranjang),
            $data['pilihan'] ?? []
        ));

        if ($request->input('aksi') === 'hapus') {
            if ($request->user() && !$request->user()->is_admin) {
                $request->user()->produkFavorit()->detach($pilihan);
            }

            foreach ($pilihan as $id) {
                unset($keranjang[$id]);
            }

            $request->session()->put('keranjang', $keranjang);
            $pilihan = [];
        }
        $request->session()->put('keranjang_pilihan', $pilihan);
        return back()->with('success', 'Pilihan keranjang diperbarui.');
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate(['jumlah' => 'required|integer|min:1|max:1000000']);
        $this->validasiStok($produk, $data['jumlah']);
        $keranjang = $request->session()->get('keranjang', []);
        abort_unless(isset($keranjang[$produk->id]), 404);
        $keranjang[$produk->id] = (int) $data['jumlah'];
        $request->session()->put('keranjang', $keranjang);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $keranjang = $request->session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            if ($request->user() && !$request->user()->is_admin) {
                $request->user()->produkFavorit()->detach($id);
            }

            unset($keranjang[$id]);
        }

        $request->session()->put('keranjang', $keranjang);

        if ($request->session()->has('keranjang_pilihan')) {
            $request->session()->put(
                'keranjang_pilihan',
                array_values(array_intersect(
                    array_keys($keranjang),
                    $request->session()->get('keranjang_pilihan')
                ))
            );
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function favorit(Request $request, Produk $produk)
    {
        abort_if($request->user()->is_admin, 403);

        $data = $request->validate([
            'favorit' => 'required|boolean',
        ]);

        $keranjang = $request->session()->get('keranjang', []);

        abort_unless(isset($keranjang[$produk->id]), 404);

        $favorit = $request->user()->produkFavorit();

        if ($data['favorit']) {
            $favorit->syncWithoutDetaching([$produk->id]);

            return back()->with('success', 'Produk ditambahkan ke favorit.');
        }

        $favorit->detach($produk->id);

        return back()->with('success', 'Produk dihapus dari favorit.');
    }

    private function validasiStok(Produk $produk, int $jumlah): void
    {
        if ($jumlah > $produk->stok) {
            throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok ' . $produk->nama_produk . '.']);
        }
    }
}
