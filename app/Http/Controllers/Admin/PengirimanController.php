<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use App\Services\AlurPengiriman;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengirimanController extends Controller
{
    public function index()
    {
        $pengiriman = Pengiriman::with('pesanan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pengiriman.index', compact('pengiriman'));
    }
    public function show($id)
    {
        $pengiriman = Pengiriman::with([
            'pesanan.user',
            'pesanan.alamat',
            'pesanan.detailPesanan.produk.material',
            'pesanan.pembayaran',
        ])->findOrFail($id);

        $alurTersedia = AlurPengiriman::tersedia();
        if ($alurTersedia) {
            $pengiriman->load(['riwayat.pelaku', 'kendala']);
        }

        return view('admin.pengiriman.show', compact(
            'pengiriman',
            'alurTersedia'
        ));
    }

    public function dataMaster(Request $request)
    {
        $jenis = $request->query('jenis', 'provinsi');

        abort_unless(in_array($jenis, [
            'provinsi',
            'kota',
            'kecamatan',
            'kelurahan',
            'ekspedisi',
        ], true), 404);

        if ($jenis === 'ekspedisi') {
            return view('admin.pengiriman.data-master', compact('jenis'));
        }

        $q = $request->validate([
            'q' => 'nullable|string|max:100',
        ])['q'] ?? '';

        $query = DB::table($jenis)->select("$jenis.*");
        $nama = "$jenis.nama_$jenis";
        $levels = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];
        $i = array_search($jenis, $levels, true);
        $columns = [];

        for ($j = $i; $j > 0; $j--) {
            $child = $levels[$j];
            $parent = $levels[$j - 1];

            $query->join($parent, "$child.{$parent}_id", '=', "$parent.id")
                ->addSelect("$parent.nama_$parent", "$parent.id as pilihan_$parent");

            $columns[] = "$parent.nama_$parent";
        }

        $columns[] = $nama;
        $columns[] = "$jenis.kode_wilayah";

        if ($q !== '') {
            $query->where(function ($sub) use ($columns, $q) {
                foreach ($columns as $column) {
                    $sub->orWhere($column, 'like', '%' . $q . '%');
                }
            });
        }

        $data = $query->orderBy($nama)
            ->orderBy("$jenis.id")
            ->paginate(10)
            ->withQueryString();

        $provinsi = DB::table('provinsi')
            ->orderBy('nama_provinsi')
            ->get(['id', 'nama_provinsi']);

        return view('admin.pengiriman.data-master', compact(
            'jenis',
            'q',
            'data',
            'provinsi'
        ));
    }


    public function wilayah(Request $request)
    {
        $v = $request->validate(['jenis' => ['required', Rule::in(['kota', 'kecamatan', 'kelurahan'])], 'induk' => 'required|integer|min:1']);
        $jenis = $v['jenis'];
        $parent = ['kota' => 'provinsi', 'kecamatan' => 'kota', 'kelurahan' => 'kecamatan'][$jenis];
        return response()->json(DB::table($jenis)->where($parent . '_id', $v['induk'])
            ->orderBy('nama_' . $jenis)->get(['id', 'nama_' . $jenis . ' as nama']));
    }

    public function storeProvinsi(Request $request)
    {
        $validated = $request->validate([
            'nama_provinsi' => [
                'required',
                'string',
                'max:100',
                'unique:provinsi,nama_provinsi',
            ],
        ]);

        DB::table('provinsi')->insert([
            'nama_provinsi' => $validated['nama_provinsi'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])
            ->with('success', 'Data provinsi berhasil ditambahkan.');
    }

    public function updateProvinsi(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_provinsi' => [
                'required',
                'string',
                'max:100',
                Rule::unique('provinsi', 'nama_provinsi')->ignore($id),
            ],
        ]);

        $provinsi = DB::table('provinsi')
            ->where('id', $id)
            ->first();

        if (!$provinsi) {
            abort(404);
        }

        if ($provinsi->kode_wilayah !== null) {
            return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
        }


        DB::table('provinsi')
            ->where('id', $id)
            ->update([
                'nama_provinsi' => $validated['nama_provinsi'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])
            ->with('success', 'Data provinsi berhasil diperbarui.');
    }

    public function destroyProvinsi($id)
    {
        return DB::transaction(function () use ($id) {
            $provinsi = DB::table('provinsi')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$provinsi) {
                abort(404);
            }

            if ($provinsi->kode_wilayah !== null) {
                return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
            }


            $digunakan = DB::table('kota')
                ->where('provinsi_id', $id)
                ->exists();

            if ($digunakan) {
                return redirect()
                    ->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])
                    ->with(
                        'error',
                        'Provinsi tidak dapat dihapus karena masih digunakan oleh data kota.'
                    );
            }

            DB::table('provinsi')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'provinsi'])
                ->with('success', 'Data provinsi berhasil dihapus.');
        });
    }

    public function storeKota(Request $request)
    {
        $validated = $request->validate([
            'provinsi_id' => [
                'required',
                'integer',
                'exists:provinsi,id',
            ],
            'nama_kota' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $sudahAda = DB::table('kota')
            ->where('provinsi_id', $validated['provinsi_id'])
            ->where('nama_kota', $validated['nama_kota'])
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
                ->with('error', 'Kota tersebut sudah terdaftar pada provinsi yang dipilih.');
        }

        DB::table('kota')->insert([
            'provinsi_id' => $validated['provinsi_id'],
            'nama_kota' => $validated['nama_kota'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
            ->with('success', 'Data kota berhasil ditambahkan.');
    }

    public function updateKota(Request $request, $id)
    {
        $validated = $request->validate([
            'provinsi_id' => [
                'required',
                'integer',
                'exists:provinsi,id',
            ],
            'nama_kota' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $kota = DB::table('kota')
            ->where('id', $id)
            ->first();

        if (!$kota) {
            abort(404);
        }

        if ($kota->kode_wilayah !== null) {
            return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
        }


        $sudahAda = DB::table('kota')
            ->where('provinsi_id', $validated['provinsi_id'])
            ->where('nama_kota', $validated['nama_kota'])
            ->where('id', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
                ->with('error', 'Kota tersebut sudah terdaftar pada provinsi yang dipilih.');
        }

        DB::table('kota')
            ->where('id', $id)
            ->update([
                'provinsi_id' => $validated['provinsi_id'],
                'nama_kota' => $validated['nama_kota'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
            ->with('success', 'Data kota berhasil diperbarui.');
    }

    public function destroyKota($id)
    {
        return DB::transaction(function () use ($id) {

            $kota = DB::table('kota')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$kota) {
                abort(404);
            }

            if ($kota->kode_wilayah !== null) {
                return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
            }


            // Periksa apakah kota masih memiliki kecamatan
            $digunakan = DB::table('kecamatan')
                ->where('kota_id', $id)
                ->exists();

            if ($digunakan) {
                return redirect()
                    ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
                    ->with(
                        'error',
                        'Kota tidak dapat dihapus karena masih digunakan oleh data kecamatan.'
                    );
            }

            // Hapus kota jika tidak memiliki kecamatan
            DB::table('kota')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kota'])
                ->with('success', 'Data kota berhasil dihapus.');
        });
    }

    public function storeKecamatan(Request $request)
    {
        $validated = $request->validate([
            'kota_id' => [
                'required',
                'integer',
                'exists:kota,id',
            ],
            'nama_kecamatan' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $namaKecamatan = trim($validated['nama_kecamatan']);

        $sudahAda = DB::table('kecamatan')
            ->where('kota_id', $validated['kota_id'])
            ->where('nama_kecamatan', $namaKecamatan)
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
                ->with(
                    'error',
                    'Kecamatan tersebut sudah terdaftar pada kota yang dipilih.'
                );
        }

        DB::table('kecamatan')->insert([
            'kota_id' => $validated['kota_id'],
            'nama_kecamatan' => $namaKecamatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
            ->with('success', 'Data kecamatan berhasil ditambahkan.');
    }

    public function updateKecamatan(Request $request, $id)
    {
        $kecamatan = DB::table('kecamatan')
            ->where('id', $id)
            ->first();

        if (!$kecamatan) {
            abort(404);
        }

        if ($kecamatan->kode_wilayah !== null) {
            return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
        }


        $validated = $request->validate([
            'kota_id' => [
                'required',
                'integer',
                'exists:kota,id',
            ],
            'nama_kecamatan' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $namaKecamatan = trim($validated['nama_kecamatan']);

        // Periksa apakah kecamatan sudah ada pada kota yang dipilih
        $sudahAda = DB::table('kecamatan')
            ->where('kota_id', $validated['kota_id'])
            ->where('nama_kecamatan', $namaKecamatan)
            ->where('id', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
                ->with(
                    'error',
                    'Kecamatan tersebut sudah terdaftar pada kota yang dipilih.'
                );
        }

        // Perbarui data kecamatan
        DB::table('kecamatan')
            ->where('id', $id)
            ->update([
                'kota_id' => $validated['kota_id'],
                'nama_kecamatan' => $namaKecamatan,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
            ->with('success', 'Data kecamatan berhasil diperbarui.');
    }

    public function destroyKecamatan($id)
    {
        return DB::transaction(function () use ($id) {

            // Cari dan kunci data kecamatan
            $kecamatan = DB::table('kecamatan')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$kecamatan) {
                abort(404);
            }

            if ($kecamatan->kode_wilayah !== null) {
                return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
            }


            // Periksa apakah kecamatan masih memiliki kelurahan
            $digunakan = DB::table('kelurahan')
                ->where('kecamatan_id', $id)
                ->exists();

            if ($digunakan) {
                return redirect()
                    ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
                    ->with(
                        'error',
                        'Kecamatan tidak dapat dihapus karena masih digunakan oleh data kelurahan.'
                    );
            }

            // Hapus kecamatan jika tidak memiliki kelurahan
            DB::table('kecamatan')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kecamatan'])
                ->with(
                    'success',
                    'Data kecamatan berhasil dihapus.'
                );
        });
    }

    public function storeKelurahan(Request $request)
    {
        $validated = $request->validate([
            'kecamatan_id' => [
                'required',
                'integer',
                'exists:kecamatan,id',
            ],
            'nama_kelurahan' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $namaKelurahan = trim($validated['nama_kelurahan']);

        // Periksa apakah kelurahan sudah terdaftar
        $sudahAda = DB::table('kelurahan')
            ->where('kecamatan_id', $validated['kecamatan_id'])
            ->where('nama_kelurahan', $namaKelurahan)
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kelurahan'])
                ->with(
                    'error',
                    'Kelurahan tersebut sudah terdaftar pada kecamatan yang dipilih.'
                );
        }

        // Simpan data kelurahan
        DB::table('kelurahan')->insert([
            'kecamatan_id' => $validated['kecamatan_id'],
            'nama_kelurahan' => $namaKelurahan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kelurahan'])
            ->with(
                'success',
                'Data kelurahan berhasil ditambahkan.'
            );
    }

    public function updateKelurahan(Request $request, $id)
    {
        $kelurahan = DB::table('kelurahan')
            ->where('id', $id)
            ->first();

        if (!$kelurahan) {
            abort(404);
        }

        if ($kelurahan->kode_wilayah !== null) {
            return redirect()->route('admin.pengiriman.dataMaster', ['jenis' => 'kelurahan'])->with('error', 'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.');
        }


        $validated = $request->validate([
            'kecamatan_id' => [
                'required',
                'integer',
                'exists:kecamatan,id',
            ],
            'nama_kelurahan' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $namaKelurahan = trim($validated['nama_kelurahan']);

        // Periksa apakah kelurahan sudah terdaftar
        $sudahAda = DB::table('kelurahan')
            ->where('kecamatan_id', $validated['kecamatan_id'])
            ->where('nama_kelurahan', $namaKelurahan)
            ->where('id', '!=', $id)
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('admin.pengiriman.dataMaster', ['jenis' => 'kelurahan'])
                ->with(
                    'error',
                    'Kelurahan tersebut sudah terdaftar pada kecamatan yang dipilih.'
                );
        }

        // Perbarui data kelurahan
        DB::table('kelurahan')
            ->where('id', $id)
            ->update([
                'kecamatan_id' => $validated['kecamatan_id'],
                'nama_kelurahan' => $namaKelurahan,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.pengiriman.dataMaster', ['jenis' => 'kelurahan'])
            ->with(
                'success',
                'Data kelurahan berhasil diperbarui.'
            );
    }

    public function destroyKelurahan($id)
    {
        return DB::transaction(function () use ($id) {
            $kelurahan = DB::table('kelurahan')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$kelurahan) {
                abort(404);
            }

            if ($kelurahan->kode_wilayah !== null) {
                return redirect()
                    ->route('admin.pengiriman.dataMaster', [
                        'jenis' => 'kelurahan',
                    ])
                    ->with(
                        'error',
                        'Wilayah berkode nasional tidak dapat diubah atau dihapus secara manual.'
                    );
            }

            // Periksa apakah kelurahan masih digunakan oleh alamat pelanggan.
            $digunakan = DB::table('alamat')
                ->where('kelurahan_id', $id)
                ->exists();

            if ($digunakan) {
                return redirect()
                    ->route('admin.pengiriman.dataMaster', [
                        'jenis' => 'kelurahan',
                    ])
                    ->with(
                        'error',
                        'Kelurahan tidak dapat dihapus karena masih digunakan oleh alamat pelanggan.'
                    );
            }

            DB::table('kelurahan')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('admin.pengiriman.dataMaster', [
                    'jenis' => 'kelurahan',
                ])
                ->with(
                    'success',
                    'Data kelurahan berhasil dihapus.'
                );
        });
    }
}
