@extends('pelanggan.layouts.app')
@section('title', 'Checkout')
@section('body-class', 'checkout')
@section('main-class', 'halaman-checkout')
@section('content')
    @php
        $parameterAlamat = $langsung ? ['langsung' => $langsung] : [];
        $urlPesanan = $langsung ? route('pelanggan.produk.show', $produk->first()) : route('pelanggan.keranjang');
    @endphp
    <nav aria-label="Breadcrumb"><a href="{{ route('pelanggan.beranda') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><a href="{{ $urlPesanan }}">{{ $langsung ? 'Produk' : 'Keranjang' }}</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span aria-current="page">Checkout</span></nav>
    <div class="judul-halaman"><h1>Checkout</h1><p>Lengkapi data pengiriman dan pilih metode pembayaran untuk menyelesaikan pesanan Anda.</p></div>
    <div class="layout-belanja">
        <div class="daftar-belanja">
            <section class="panel checkout-alamat">
                <div class="judul-bagian"><h2><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Alamat Pengiriman</h2><a href="{{ route('pelanggan.alamat.create', $parameterAlamat) }}">+ Tambah Alamat Baru</a></div>
                <form class="pilihan-alamat" action="{{ route('pelanggan.checkout') }}" method="GET" data-pilih-alamat>
                    @if($langsung)
                        <input type="hidden" name="langsung" value="{{ $langsung }}">
                    @endif
                    @forelse($alamat as $item)
                        @php
                            $wilayah = $wilayahAlamat->get($item->kelurahan_id);
                        @endphp
                        <div class="alamat-dipilih">
                            <label for="alamat-{{ $item->id }}"><input id="alamat-{{ $item->id }}" type="radio" name="alamat_id" value="{{ $item->id }}" @checked($alamatDipilih?->id === $item->id) required><span><strong>{{ $item->nama_penerima }}</strong><span class="detail-alamat">{{ $item->alamat_lengkap }}</span><span class="detail-alamat">{{ collect([$wilayah?->nama_kecamatan, $wilayah?->nama_kota, $wilayah?->nama_provinsi])->filter()->implode(', ') }} {{ $item->kode_pos }}</span><span class="detail-alamat">No. HP: {{ $item->nomor_telepon }}</span></span></label>
                            <a class="ubah-alamat" href="{{ route('pelanggan.alamat.edit', ['id' => $item->id] + $parameterAlamat) }}">Ubah <i class="bi bi-pencil" aria-hidden="true"></i></a>
                        </div>
                    @empty
                        <p>Tambahkan alamat terlebih dahulu untuk melanjutkan checkout.</p>
                    @endforelse
                    <noscript><button class="tombol-outline" type="submit">Gunakan Alamat</button></noscript>
                </form>
            </section>

            <section class="panel checkout-ekspedisi">
                <h2>
                    <i class="bi bi-truck" aria-hidden="true"></i>
                    Pilihan Ekspedisi
                </h2>

                <p>Pilih layanan pengiriman yang tersedia untuk alamat Anda.</p>

                <div class="berat-pengiriman">
                    <span>Total Berat Produk</span>
                    <strong>
                        @if($beratGram < 1000)
                            {{ number_format($beratGram, 0, ',', '.') }} gram
                        @else
                            {{ number_format($beratGram / 1000, 3, ',', '.') }} kg
                        @endif
                    </strong>
                </div>

                @if($alamatDipilih)
                    <form action="{{ route('pelanggan.checkout.ongkir', $parameterAlamat) }}" method="POST">
                        @csrf
                        <input type="hidden" name="alamat_id" value="{{ $alamatDipilih->id }}">

                        <button type="submit" class="tombol-outline tombol-cek-ongkir">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            {{ count($daftarOngkir) ? 'Cek Ulang Ongkir' : 'Cek Ongkir' }}
                        </button>
                    </form>

                    @if($pesanOngkir)
                        <p class="pesan-ongkir" role="alert">
                            {{ $pesanOngkir }}
                        </p>
                    @endif

                    @if(count($daftarOngkir))
                        <form action="{{ route('pelanggan.checkout') }}" method="GET" class="daftar-ekspedisi">
                            @if($langsung)
                                <input type="hidden" name="langsung" value="{{ $langsung }}">
                            @endif

                            <input type="hidden" name="alamat_id" value="{{ $alamatDipilih->id }}">
                            <input type="hidden" name="kutipan" value="{{ $kutipan['id'] }}">

                            @foreach($daftarOngkir as $index => $tarif)
                                <label class="pilihan-ekspedisi">
                                    <input type="radio"
                                        name="layanan"
                                        value="{{ $index }}"
                                        @checked(($kutipan['pilihan'] ?? null) === $index)
                                        required>

                                    <span class="info-ekspedisi">
                                        <strong>
                                            {{ $tarif['kode'] === 'jnt' ? 'J&T Express' : 'JNE' }}
                                            — {{ $tarif['layanan'] }}
                                        </strong>
                                        <small>{{ $tarif['deskripsi'] }}</small>
                                        <small>
                                            Estimasi:
                                            {{ empty($tarif['estimasi']) || $tarif['estimasi'] === '-'
                                                ? 'Belum tersedia'
                                                : str_replace('day', 'hari', $tarif['estimasi']) }}
                                        </small>
                                    </span>

                                    <strong class="harga-ekspedisi">
                                        Rp{{ number_format($tarif['ongkir'], 0, ',', '.') }}
                                    </strong>
                                </label>
                            @endforeach

                            <button type="submit" class="tombol-outline tombol-pilih-ekspedisi">
                                Gunakan Ekspedisi
                            </button>
                        </form>
                    @elseif($kutipan && !$pesanOngkir)
                        <p class="pesan-ongkir">
                            Belum ada layanan ekspedisi yang tersedia.
                        </p>
                    @endif
                @else
                    <p>Tambahkan alamat pengiriman terlebih dahulu.</p>
                @endif
            </section>

            <section class="panel checkout-pembayaran">
                <h2><i class="bi bi-credit-card" aria-hidden="true"></i> Metode Pembayaran</h2>
                <p>Pilih salah satu metode pembayaran yang tersedia.</p>
                @php
                    $jenisPembayaran = [
                        'Transfer Bank' => ['Transfer Bank', 'bank', 'Pembayaran melalui virtual account.'],
                        'E-Wallet' => ['E-Wallet', 'wallet2', 'Pembayaran menggunakan DANA.'],
                        'QRIS' => ['QRIS', 'qr-code', 'Pembayaran dengan scan QRIS.'],
                    ];
                    $pilihanLama = old('metode_pembayaran');
                    $jenisAwal = is_string($pilihanLama) && isset($metode[$pilihanLama])
                        ? $pilihanLama
                        : (count($metode) === 1 ? array_key_first($metode) : null);
                @endphp
                <form id="form-checkout" action="{{ route('pelanggan.checkout.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="checkout_token" value="{{ $token }}">
                    @if($langsung)
                        <input type="hidden" name="langsung" value="{{ $langsung }}">
                    @endif
                    <input type="hidden" name="alamat_id" value="{{ $alamatDipilih?->id }}">
                    @foreach($jenisPembayaran as $jenis => [$nama, $ikon, $deskripsi])
                        <div class="grup-pembayaran">
                            <label class="pilihan-bayar" for="metode-{{ $loop->index }}">
                                <input id="metode-{{ $loop->index }}" type="radio" name="metode_pembayaran" value="{{ $jenis }}" @checked($jenis === $jenisAwal) @disabled(!isset($metode[$jenis])) required>
                                <i class="bi bi-{{ $ikon }}" aria-hidden="true"></i>
                                <span class="deskripsi-metode"><strong>{{ $nama }}</strong><small>{{ $deskripsi }}</small></span>
                                <span class="label-penyedia"><span>{{ isset($metode[$jenis]) ? 'Midtrans' : 'Belum tersedia' }}</span></span>
                            </label>
                        </div>
                    @endforeach
                    <details class="catatan-checkout" @if(old('catatan')) open @endif><summary>Catatan (opsional)</summary><label class="sr-only" for="catatan">Catatan pesanan</label><textarea id="catatan" name="catatan" maxlength="2000">{{ old('catatan') }}</textarea></details>
                </form>
            </section>
        </div>
        <aside class="panel ringkasan">
            <div class="judul-bagian"><h2><i class="bi bi-cart3" aria-hidden="true"></i> Ringkasan Pesanan</h2><a href="{{ $urlPesanan }}">Ubah Pesanan <i class="bi bi-pencil" aria-hidden="true"></i></a></div>
            <ul class="daftar-checkout">
                @foreach($produk as $item)
                    <li><div class="foto-checkout">@include('pelanggan.partials.gambar', ['path' => $item->gambar[0] ?? null, 'nama' => $item->nama_produk])</div><div class="info-checkout"><strong>{{ $item->nama_produk }}</strong>@if($item->material)<small>{{ $item->material->nama_material }}</small>@endif @if($item->ukuran)<small>{{ $item->ukuran }}</small>@endif</div><div class="harga-checkout"><strong>Rp{{ number_format($hargaProduk[$item->id]['harga_satuan'], 0, ',', '.') }}</strong><small>× {{ $keranjang[$item->id] }}</small></div></li>
                @endforeach
            </ul>
            <div class="baris-total"><span>Subtotal Produk ({{ $produk->count() }} item)</span><strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong></div>
            @if($potongan > 0)
                <div class="baris-total"><span>Potongan Harga Grosir</span><strong>−Rp{{ number_format($potongan, 0, ',', '.') }}</strong></div>
            @endif

            @if($total !== null)
                <div class="baris-total">
                    <span>
                        Ongkos Kirim
                        ({{ strtoupper($ongkir['kode']) }} {{ $ongkir['layanan'] }})
                    </span>
                    <strong>
                        Rp{{ number_format($ongkir['ongkir'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="baris-total total-bayar">
                    <span>Total Pembayaran</span>
                    <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            @else
                <div class="baris-total">
                    <span>Ongkos Kirim</span>
                    <strong>—</strong>
                </div>

                <div class="baris-total total-bayar">
                    <span>Total Pembayaran</span>
                    <strong>—</strong>
                </div>

                <p role="status">
                    Pilih alamat dan layanan ekspedisi untuk mengetahui total pembayaran.
                </p>
            @endif

            @if(!$metode)
                <p role="status">Kanal pembayaran Midtrans belum tersedia.</p>
            @endif
            <button class="tombol-penuh" type="submit" form="form-checkout" @disabled(!$metode || !$token)><i class="bi bi-credit-card" aria-hidden="true"></i> Bayar Sekarang</button>
        </aside>
    </div>
@endsection
