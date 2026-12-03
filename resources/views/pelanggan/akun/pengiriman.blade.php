@php
    $pengiriman = $pesanan->pengiriman;

    $kendalaAktif = $pengiriman->kendala
        ->contains(fn($kendala) => !$kendala->diselesaikan_at);

    $barangSampai = $pengiriman->menggunakanEkspedisi()
        && $pengiriman->tahap() === \App\Models\Pengiriman::SAMPAI
        && $pesanan->status_pesanan === 'Dikirim'
        && $pengiriman->memilikiResi();
@endphp

<section class="informasi-pengiriman operasional-kirim" id="lacak-pengiriman">

    <h2>
        <i class="bi bi-truck"></i>
        Lacak Pengiriman
    </h2>

    <div class="kirim-penerima">
        <h3>
            <i class="bi bi-geo-alt"></i>
            Informasi Penerima
        </h3>

        <p>
            <strong>{{ $pengiriman->nama_penerima }}</strong>
            · {{ $pengiriman->nomor_telepon }}
        </p>

        <p>{{ $pengiriman->alamat_pengiriman }}</p>
    </div>

    <x-pengiriman.timeline :pengiriman="$pengiriman" />

    @if(
        $pengiriman->menggunakanEkspedisi()
        && $pengiriman->tahap() === \App\Models\Pengiriman::PERJALANAN
        && !$kendalaAktif
    )

        <div class="kirim-informasi" role="status">
            <i class="bi bi-truck"></i>

            <div>
                <strong>Pesanan Dalam Perjalanan</strong>

                @if($pengiriman->simulasi_pengiriman)

                    <p>
                        Simulasi pengiriman melalui
                        {{ $pengiriman->namaEkspedisi() }}
                        sedang berlangsung.
                    </p>

                @else

                    <p>
                        Pesanan Anda telah diserahkan kepada
                        {{ $pengiriman->namaEkspedisi() }}
                        dengan layanan {{ $pengiriman->layanan_ekspedisi }}.
                        Status diperbarui berdasarkan informasi
                        yang dicatat oleh admin.
                    </p>

                @endif
            </div>
        </div>

    @endif

    <x-pengiriman.kendala :pengiriman="$pengiriman" />

    @if($barangSampai)

        <div class="kirim-informasi berhasil">
            <i class="bi bi-check-circle-fill"></i>

            <div>
                <strong>
                    {{ $pengiriman->simulasi_pengiriman
                        ? 'Simulasi Barang Sampai'
                        : 'Barang Telah Sampai' }}
                </strong>

                @if($pengiriman->simulasi_pengiriman)

                    <p>
                        Pengiriman simulasi telah mencapai tahap
                        barang sampai. Anda dapat mengonfirmasi
                        penerimaan untuk menyelesaikan demonstrasi.
                    </p>

                @else

                    <p>
                        Pastikan jumlah dan kondisi barang sudah sesuai
                        sebelum mengonfirmasi penerimaan pesanan.
                    </p>

                @endif
            </div>
        </div>

        @unless($kendalaAktif)

            <div class="kirim-tindakan">

                <form method="POST"
                    action="{{ route('pelanggan.pengiriman.terima', $pengiriman) }}"
                    data-judul="{{ $pengiriman->simulasi_pengiriman
                        ? 'Konfirmasi Penerimaan Simulasi'
                        : 'Konfirmasi Penerimaan' }}"
                    data-konfirmasi-pengiriman="{{ $pengiriman->simulasi_pengiriman
                        ? 'Selesaikan penerimaan pesanan simulasi ini? Tidak ada barang fisik yang dikirim melalui simulasi.'
                        : 'Pastikan jumlah dan kondisi barang telah sesuai sebelum mengonfirmasi penerimaan pesanan.' }}"
                    data-setuju="{{ $pengiriman->simulasi_pengiriman
                        ? 'Ya, Selesaikan Simulasi'
                        : 'Ya, Pesanan Diterima' }}">

                    @csrf

                    <button class="kirim-tombol kirim-terima" type="submit">
                        <i class="bi bi-check-circle"></i>

                        {{ $pengiriman->simulasi_pengiriman
                            ? 'Selesaikan Simulasi'
                            : 'Pesanan Diterima' }}
                    </button>

                </form>

                <x-pengiriman.form-kendala
                    :action="route('pelanggan.pengiriman.kendala', $pengiriman)" />

            </div>

        @endunless

        <x-pengiriman.konfirmasi />

    @endif

</section>
