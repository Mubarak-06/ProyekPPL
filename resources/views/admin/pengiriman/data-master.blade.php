@extends('admin.layouts.app')

@section('title', 'Data Master Pengiriman')

@push('styles')
    <style>
        .dm-title {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .dm-breadcrumb {
            font-size: 11px;
            color: #64748B;
            margin: 5px 0 20px;
        }

        .dm-breadcrumb a {
            color: inherit;
            text-decoration: none;
        }

        .dm-main-tabs {
            display: inline-flex;
            align-items: stretch;
            gap: 0;
            margin-bottom: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }

        .dm-main-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 17px;
            border: none;
            border-radius: 0;
            background: #FFFFFF;
            color: #64748B;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }

        .dm-main-tab+.dm-main-tab {
            border-left: 1px solid #E2E8F0;
        }

        .dm-main-tab.active {
            background: #008A50;
            color: #FFFFFF;
        }

        .dm-main-tab:not(.active):hover {
            background: #F8FAFC;
        }

        /* Tab wilayah dan ekspedisi */
        .dm-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
        }

        .dm-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 17px;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background: #FFFFFF;
            color: #64748B;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }

        .dm-tab.active {
            background: #008A50;
            border-color: #008A50;
            color: #FFFFFF;
        }

        .dm-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 22px;
        }

        .dm-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .dm-card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            color: #111827;
        }

        .dm-description {
            font-size: 12px;
            color: #64748B;
            margin: 5px 0 0;
        }

        .dm-add {
            background: #008A50;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            padding: 10px 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            cursor: pointer;
        }







        .dm-table {
            width: 100% !important;
            border-collapse: collapse;
            font-size: 12px;
        }

        .dm-table th,
        .dm-table td {
            padding: 12px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
        }

        .dm-table th {
            font-weight: 600;
            color: #111827;
        }

        .dm-table td {
            color: #334155;
        }

        .dm-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border: 1px solid #008A50;
            border-radius: 6px;
            color: #008A50;
            background: #FFFFFF;
            margin-right: 5px;
        }

        .dm-action.delete {
            border-color: #EF4444;
            color: #EF4444;
        }

        @media (max-width: 600px) {
            .dm-card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        .dm-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .dm-modal-overlay.active {
            display: flex;
        }

        .dm-modal {
            background: #FFFFFF;
            width: 100%;
            max-width: 460px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .dm-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .dm-modal-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        .dm-modal-close {
            border: none;
            background: transparent;
            font-size: 24px;
            color: #64748B;
            cursor: pointer;
        }

        .dm-form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #111827;
        }

        .dm-form-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            box-sizing: border-box;
        }

        .dm-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 26px;
        }

        .dm-btn-cancel,
        .dm-btn-save {
            padding: 10px 18px;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            cursor: pointer;
        }

        .dm-btn-cancel {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #64748B;
        }

        .dm-btn-save {
            background: #008A50;
            border: 1px solid #008A50;
            color: #FFFFFF;
        }

        .dm-btn-save:hover {
            background: #007344;
        }


        /* Tampilan Data Master mengikuti tabel Produk */

        .dm-table-wrap {
            margin-top: 25px;
            overflow-x: auto;
        }

        .dm-table-wrap .dm-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-family: 'Poppins', sans-serif;
            font-size: 11px !important;
        }

        .dm-table-wrap .dm-table thead th {
            font-size: 10px !important;
            font-weight: 600 !important;
            color: #64748B !important;
            text-transform: uppercase;
            padding: 14px 12px !important;
            border-bottom: 1px solid #E2E8F0 !important;
        }

        .dm-table-wrap .dm-table tbody td {
            font-size: 11px !important;
            color: #334155;
            padding: 12px !important;
            vertical-align: middle;
            border-bottom: 1px solid #F1F5F9 !important;
        }

        .dm-search, .dm-pages { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:16px; font-size:12px; }
        .dm-search input { max-width:300px; }
        .dm-pages a { color:#008A50; text-decoration:none; }
        .dm-field { margin-bottom:12px; }
        /* Informasi ekspedisi */
        .dm-ekspedisi-info {
            margin-top: 20px;
            padding: 18px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background: #F8FAFC;
        }

        .dm-ekspedisi-info h3 {
            margin: 0 0 12px;
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }

        .dm-ekspedisi-info h3 i {
            color: #008A50;
            margin-right: 5px;
        }

        .dm-ekspedisi-info p {
            margin: 0;
            font-size: 12px;
            line-height: 1.8;
            color: #64748B;
        }

        .dm-ekspedisi-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            background: #F1F5F9;
            color: #64748B;
            font-size: 11px;
            font-weight: 500;
        }

        .dm-ekspedisi-status.aktif {
            background: #DCFCE7;
            color: #166534;
        }

        .dm-ekspedisi-detail {
            display: grid;
            grid-template-columns: 170px minmax(0, 1fr);
            gap: 12px 20px;
            margin: 0;
            font-size: 12px;
            line-height: 1.6;
        }

        .dm-ekspedisi-detail dt {
            color: #64748B;
            font-weight: 400;
        }

        .dm-ekspedisi-detail dd {
            margin: 0;
            color: #111827;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .dm-ekspedisi-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 20px;
            padding: 14px 16px;
            border: 1px solid #FDE68A;
            border-radius: 8px;
            background: #FFFBEB;
            color: #92400E;
            font-size: 12px;
            line-height: 1.8;
        }

        .dm-ekspedisi-note i {
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .dm-ekspedisi-detail {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .dm-ekspedisi-detail dd {
                margin-bottom: 10px;
            }

            .dm-ekspedisi-info {
                padding: 14px;
            }
        }
    </style>
@endpush
@section('content')
    @if(session('success'))
        <div style="padding:12px 16px; margin-bottom:16px;
                                                                                    background:#DCFCE7; color:#166534;
                                                                                    border-radius:6px; font-size:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:12px 16px; margin-bottom:16px;
                                                                                    background:#FEE2E2; color:#991B1B;
                                                                                    border-radius:6px; font-size:12px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:12px 16px; margin-bottom:16px;
                                                                                    background:#FEE2E2; color:#991B1B;
                                                                                    border-radius:6px; font-size:12px;">
            {{ $errors->first() }}
        </div>
    @endif
    <h1 class="dm-title">Pengiriman</h1>

    <div class="dm-breadcrumb">
        <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
        &nbsp; › &nbsp; Pengiriman
    </div>

    <div class="dm-main-tabs">
        <a href="{{ route('admin.pengiriman.index') }}" class="dm-main-tab">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>

        <a href="{{ route('admin.pengiriman.dataMaster') }}" class="dm-main-tab active">
            <i class="bi bi-database"></i> Kelola Data Master
        </a>
    </div>

    @php
        $levels = ['provinsi', 'kota', 'kecamatan', 'kelurahan', 'ekspedisi'];

        $parents = array_slice($levels, 0, array_search($jenis, $levels));

        $label = [
            'provinsi' => 'Provinsi',
            'kota' => 'Kabupaten/Kota',
            'kecamatan' => 'Kecamatan',
            'kelurahan' => 'Kelurahan/Desa',
            'ekspedisi' => 'Ekspedisi',
        ];

        $daftarEkspedisi = [
            'jne' => [
                'nama' => 'JNE',
                'layanan' => 'REG, YES',
            ],
            'jnt' => [
                'nama' => 'J&T Express',
                'layanan' => 'EZ',
            ],
        ];

        $kurirAktif = explode(':', strtolower(
            (string) config('services.rajaongkir.couriers', '')
        ));
    @endphp

    <div class="dm-card">

        <div class="dm-card-header">
            <div>
                <h2>Data Master</h2>
                <p class="dm-description">
                    Kelola wilayah dan informasi ekspedisi pengiriman.
                </p>
            </div>

            @if($jenis !== 'ekspedisi')
                <button type="button" class="dm-add" id="dmTambah">
                    + Tambah {{ $label[$jenis] }}
                </button>
            @endif
        </div>

        <div class="dm-tabs">
            @foreach($levels as $level)
                <a class="dm-tab {{ $jenis === $level ? 'active' : '' }}"
                    href="{{ route('admin.pengiriman.dataMaster', ['jenis' => $level]) }}">
                    {{ $label[$level] }}
                </a>
            @endforeach
        </div>

        @if($jenis === 'ekspedisi')

            <div class="dm-ekspedisi-info">
                <h3>
                    <i class="bi bi-truck"></i>
                    Informasi Ekspedisi
                </h3>

                <p>
                    Biaya pengiriman dihitung melalui RajaOngkir
                    berdasarkan alamat tujuan, berat barang,
                    dan layanan ekspedisi yang dipilih pelanggan.
                </p>
            </div>

            <div class="dm-table-wrap">
                <table class="dm-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Ekspedisi</th>
                            <th>Kode</th>
                            <th>Layanan</th>
                            <th>Status Konfigurasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($daftarEkspedisi as $kode => $ekspedisi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ekspedisi['nama'] }}</td>
                                <td>{{ strtoupper($kode) }}</td>
                                <td>{{ $ekspedisi['layanan'] }}</td>
                                <td>
                                    <span class="dm-ekspedisi-status {{ in_array($kode, $kurirAktif, true) ? 'aktif' : '' }}">
                                        {{ in_array($kode, $kurirAktif, true) ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="dm-ekspedisi-info">
                <h3>
                    <i class="bi bi-gear"></i>
                    Konfigurasi Pengiriman
                </h3>

                <dl class="dm-ekspedisi-detail">
                    <dt>Penyedia tarif</dt>
                    <dd>RajaOngkir</dd>

                    <dt>API Key</dt>
                    <dd>
                        {{ filled(config('services.rajaongkir.key')) ? 'Terkonfigurasi' : 'Belum dikonfigurasi' }}
                    </dd>

                    <dt>ID wilayah asal</dt>
                    <dd>{{ config('services.rajaongkir.origin_id') ?: '-' }}</dd>

                    <dt>Satuan berat</dt>
                    <dd>Gram</dd>

                    <dt>Pengiriman aktual</dt>
                    <dd>Input nomor resi secara manual</dd>

                    <dt>Fitur simulasi</dt>
                    <dd>
                        {{ config('services.rajaongkir.simulasi_pengiriman') ? 'Diaktifkan' : 'Dinonaktifkan' }}
                    </dd>

                    <dt>Pelacakan</dt>
                    <dd>Pembaruan status melalui sistem toko</dd>
                </dl>
            </div>

            <div class="dm-ekspedisi-note">
                <i class="bi bi-info-circle"></i>
                <span>
                    Ketersediaan layanan dan tarif bergantung pada
                    hasil pengecekan RajaOngkir saat checkout.
                    Nomor resi simulasi bukan nomor resi resmi ekspedisi.
                    Sistem tidak melakukan booking, pickup,
                    atau pelacakan otomatis melalui API ekspedisi.
                </span>
            </div>

        @else

            <form class="dm-search" method="GET"
                action="{{ route('admin.pengiriman.dataMaster') }}">

                <input type="hidden" name="jenis" value="{{ $jenis }}">

                <input class="dm-form-input" name="q"
                    value="{{ $q }}" maxlength="100"
                    placeholder="Cari nama atau wilayah...">

                <button class="dm-add">Cari</button>

                <a href="{{ route('admin.pengiriman.dataMaster', ['jenis' => $jenis]) }}">
                    Reset
                </a>
            </form>

            <div class="dm-table-wrap">
                <table class="dm-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Wilayah</th>
                            <th>{{ $label[$jenis] }}</th>

                            @foreach(array_reverse($parents) as $parent)
                                <th>{{ $label[$parent] }}</th>
                            @endforeach

                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ $item->kode_wilayah ?? '-' }}</td>
                                <td>{{ $item->{'nama_'.$jenis} }}</td>

                                @foreach(array_reverse($parents) as $parent)
                                    <td>{{ $item->{'nama_'.$parent} }}</td>
                                @endforeach

                                <td>
                                    @if($item->kode_wilayah !== null)
                                        <span title="Data nasional dilindungi">
                                            Terkunci
                                        </span>
                                    @else
                                        <button type="button"
                                            class="dm-action"
                                            data-edit="{{ json_encode($item) }}"
                                            data-url="{{ route('admin.pengiriman.'.$jenis.'.update', ['id' => $item->id]) }}"
                                            aria-label="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form method="POST"
                                            action="{{ route('admin.pengiriman.'.$jenis.'.destroy', ['id' => $item->id]) }}"
                                            style="display:inline"
                                            onsubmit="return confirm('Hapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="dm-action delete"
                                                aria-label="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 4 + count($parents) }}">
                                    Data tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="dm-pages">
                <span>
                    {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }}
                    dari {{ $data->total() }} data
                </span>

                @if($data->previousPageUrl())
                    <a href="{{ $data->previousPageUrl() }}">‹ Sebelumnya</a>
                @endif

                <span>
                    Halaman {{ $data->currentPage() }} / {{ $data->lastPage() }}
                </span>

                @if($data->nextPageUrl())
                    <a href="{{ $data->nextPageUrl() }}">Berikutnya ›</a>
                @endif
            </div>

        @endif

    </div>

    @if($jenis !== 'ekspedisi')

        <div class="dm-modal-overlay" id="dmModal">
            <div class="dm-modal" role="dialog"
                aria-modal="true" aria-labelledby="dmJudul">

                <div class="dm-modal-header">
                    <h3 id="dmJudul"></h3>

                    <button type="button" class="dm-modal-close"
                        data-close aria-label="Tutup">&times;</button>
                </div>

                <form method="POST" id="dmForm"
                    action="{{ route('admin.pengiriman.'.$jenis.'.store') }}">

                    @csrf

                    <input type="hidden" name="_method"
                        value="PUT" disabled id="dmMethod">

                    @foreach($parents as $parent)
                        <div class="dm-field">

                            <label class="dm-form-label"
                                for="pilihan_{{ $parent }}">
                                {{ $label[$parent] }}
                            </label>

                            <select class="dm-form-input"
                                id="pilihan_{{ $parent }}"
                                data-level="{{ $parent }}"
                                @if($loop->last) name="{{ $parent }}_id" @endif
                                required>

                                <option value="">
                                    Pilih {{ $label[$parent] }}
                                </option>

                                @if($parent === 'provinsi')
                                    @foreach($provinsi as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->nama_provinsi }}
                                        </option>
                                    @endforeach
                                @endif

                            </select>
                        </div>
                    @endforeach

                    <label class="dm-form-label">
                        Nama {{ $label[$jenis] }}
                    </label>

                    <input class="dm-form-input"
                        name="nama_{{ $jenis }}"
                        maxlength="100" required>

                    <p id="dmError" role="alert"
                        style="color:#DC2626;font-size:12px"></p>

                    <div class="dm-modal-footer">
                        <button type="button" class="dm-btn-cancel" data-close>
                            Batal
                        </button>

                        <button class="dm-btn-save" id="dmSave">
                            Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>

    @endif

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!document.getElementById('dmModal')) return;
    const modal = document.getElementById('dmModal'), form = document.getElementById('dmForm');
    const method = document.getElementById('dmMethod'), save = document.getElementById('dmSave'), error = document.getElementById('dmError');
    const selects = [...form.querySelectorAll('[data-level]')];
    const store = form.action, endpoint = @json(route('admin.pengiriman.wilayah')), jenis = @json($jenis), label = @json($label[$jenis]);
    let version = 0;
    function clear(i) { for (const s of selects.slice(i)) { s.replaceChildren(new Option('Pilih wilayah','')); s.disabled = true; } }
    async function load(i, parent, selected, v) {
        const s = selects[i];
        const url = new URL(endpoint, location.href); url.searchParams.set('jenis',s.dataset.level); url.searchParams.set('induk',parent);
        const res = await fetch(url,{headers:{Accept:'application/json'}}); if (!res.ok) throw Error('Gagal memuat wilayah.');
        const rows = await res.json(); if (v !== version) return;
        for (const row of rows) s.add(new Option(row.nama,row.id));
        s.disabled = false; if (selected) { s.value = selected; if (!s.value) throw Error('Wilayah lama tidak ditemukan.'); }
    }
    function ready() { save.disabled = selects.some(s=>s.disabled || !s.value); }
    selects.forEach((s,i)=>s.addEventListener('change',async()=>{
        const v=++version; clear(i+1); error.textContent=''; save.disabled=true;
        try { if(s.value && selects[i+1]) await load(i+1,s.value,null,v); if(v===version) ready(); }
        catch(e){if(v===version) error.textContent=e.message;}
    }));
    async function open(item,url) {
        const v=++version; form.reset(); clear(1); error.textContent=''; save.disabled=true;
        method.disabled=!item; form.action=url||store; document.getElementById('dmJudul').textContent=(item?'Edit ':'Tambah ')+label;
        modal.classList.add('active');
        if(item) {
            for(const field of form.querySelectorAll('input:not([type=hidden])')) field.value=item[field.name]??'';
            try { if(selects.length) selects[0].value=item.pilihan_provinsi;
                for(let i=1;i<selects.length;i++){await load(i,selects[i-1].value,item['pilihan_'+selects[i].dataset.level],v); if(v!==version)return;}
            } catch(e){if(v===version)error.textContent=e.message;return;}
        }
        if(v===version)ready();
    }
    function close(){++version;modal.classList.remove('active');}
    document.getElementById('dmTambah').addEventListener('click',()=>open(null));
    document.querySelectorAll('[data-edit]').forEach(btn=>btn.addEventListener('click',()=>open(JSON.parse(btn.dataset.edit),btn.dataset.url)));
    modal.querySelectorAll('[data-close]').forEach(btn=>btn.addEventListener('click',close));
    modal.addEventListener('click',e=>{if(e.target===modal)close();});
    document.addEventListener('keydown',e=>{if(e.key==='Escape')close();});
    form.addEventListener('submit',e=>{if(save.disabled)e.preventDefault();});
});
</script>
@endpush
