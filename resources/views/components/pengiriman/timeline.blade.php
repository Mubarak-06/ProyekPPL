@props(['pengiriman', 'ringkas' => false, 'tampilkanPelaku' => false])

@php
    $pesanan = $pengiriman->pesanan;
    $waktu = fn($nilai) => $nilai->copy()
        ->timezone(config('toko.timezone'))
        ->format('d/m/Y H:i') . ' WITA';

    $riwayat = $pengiriman->riwayat;
@endphp

<p>
    Metode
    <strong>
        {{ $pengiriman->namaEkspedisi() }}
        – {{ $pengiriman->layanan_ekspedisi }}
    </strong>
</p>

<p>
    Status
    <strong>{{ $pengiriman->tahap() }}</strong>
</p>

<p>
    Nomor resi
    <strong>
        {{ $pengiriman->nomor_resi ?: 'Belum tersedia' }}
    </strong>
</p>

<p>
    Estimasi ekspedisi
    <strong>
        {{ $pengiriman->estimasi_ekspedisi ?: 'Belum tersedia' }}
    </strong>
</p>

@if($pengiriman->simulasi_pengiriman)

    <p>
        <strong>
            <i class="bi bi-info-circle"></i>
            Pengiriman Simulasi
        </strong>
    </p>

    <p>
        Nomor resi dan riwayat pengiriman ini
        merupakan simulasi sistem, bukan
        informasi pelacakan dari ekspedisi.
    </p>

@elseif($pengiriman->memilikiResi())

    <p>
        Status pengiriman diperbarui secara
        manual oleh admin, bukan pelacakan
        otomatis dari ekspedisi.
    </p>

@endif

@unless($ringkas)

    <ol class="kirim-timeline">

        @if($pesanan->created_at)
            <li>
                Pesanan dibuat
                <time datetime="{{ $pesanan->created_at->toAtomString() }}">
                    {{ $waktu($pesanan->created_at) }}
                </time>
            </li>
        @endif

        @if(
            $pesanan->pembayaran?->status_pembayaran === 'Berhasil'
            && $pesanan->pembayaran->waktu_pembayaran
        )
            <li>
                Pembayaran berhasil
                <time datetime="{{ $pesanan->pembayaran->waktu_pembayaran->toAtomString() }}">
                    {{ $waktu($pesanan->pembayaran->waktu_pembayaran) }}
                </time>
            </li>
        @endif

        @foreach($riwayat as $entri)

            <li>
                @if(
                    $pengiriman->simulasi_pengiriman
                    && in_array($entri->status_baru, [
                        'Dalam Perjalanan',
                        'Barang Sampai',
                        'Diterima',
                    ], true)
                )
                    Simulasi:
                @endif

                {{ match ($entri->status_baru) {
                    'Disiapkan' => 'Pesanan diproses',
                    'Siap Dikirim' => 'Barang siap dikirim',
                    'Dalam Perjalanan' => 'Barang dalam perjalanan',
                    'Barang Sampai' => 'Barang telah sampai',
                    'Diterima' => 'Pesanan diterima',
                    default => $entri->status_baru,
                } }}

                <time datetime="{{ $entri->terjadi_at->toAtomString() }}">
                    {{ $waktu($entri->terjadi_at) }}
                </time>

                @if($tampilkanPelaku)
                    <small>
                        {{ $entri->status_lama }}
                        → {{ $entri->status_baru }} ·
                        {{ $entri->pelaku?->name ?? ($entri->pelaku_id ? 'Akun tidak tersedia' : 'Sistem') }}
                    </small>
                @endif

                @if($entri->catatan)
                    {{ $entri->catatan }}
                @endif
            </li>

        @endforeach

    </ol>

@endunless