<section class="operasional-kirim" id="operasional-pengiriman">

    <h2 class="kirim-operasional-title">
        <i class="bi bi-truck"></i>
        Operasional Pengiriman
    </h2>

    @if(session('success'))
        <div class="kirim-alert kirim-alert-success" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @foreach($errors->all() as $pesan)
        <div class="kirim-alert kirim-alert-danger" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ $pesan }}</span>
        </div>
    @endforeach

    <p>
        Pelanggan:
        <strong>{{ $pengiriman->pesanan->user?->name }}</strong>
    </p>

    <x-pengiriman.timeline :pengiriman="$pengiriman" :tampilkan-pelaku="true" />

    @if($alurTersedia)

        <x-pengiriman.kendala :pengiriman="$pengiriman" />

        @if($pengiriman->menggunakanEkspedisi())

            @php
                $tahapEkspedisi = $pengiriman->tahap();

                $kendalaAktif = $pengiriman->kendala
                    ->firstWhere('diselesaikan_at', null);

                $aksiEkspedisi = match ($tahapEkspedisi) {
                    \App\Models\Pengiriman::DISIAPKAN => 'siapkan',
                    \App\Models\Pengiriman::SIAP => 'kirim-ekspedisi',
                    \App\Models\Pengiriman::PERJALANAN => 'sampai-ekspedisi',
                    default => null,
                };

                $hambatanEkspedisi = $aksiEkspedisi
                    ? app(\App\Services\PemeriksaanPembayaranPengiriman::class)
                        ->hambatanPembayaranMidtrans(
                            $pengiriman->pesanan,
                            $aksiEkspedisi,
                            false
                        )
                    : null;
            @endphp

            @if($pengiriman->simulasi_pengiriman)

                <div class="kirim-alert kirim-alert-warning">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Pengiriman ini merupakan simulasi.
                        Nomor resi dan status bukan berasal
                        dari sistem ekspedisi.
                    </span>
                </div>

            @endif

            @if($kendalaAktif)

                <div class="kirim-alert kirim-alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span>
                        Selesaikan kendala aktif sebelum
                        melanjutkan pengiriman.
                    </span>
                </div>

            @elseif($hambatanEkspedisi)

                <div class="kirim-alert kirim-alert-warning">
                    <i class="bi bi-shield-exclamation"></i>
                    <span>{{ $hambatanEkspedisi }}</span>
                </div>

            @elseif(
                    $tahapEkspedisi === \App\Models\Pengiriman::DISIAPKAN
                    && $pengiriman->pesanan->status_pesanan === 'Diproses'
                )

                <form class="kirim-form" method="POST" action="{{ route('admin.pengiriman.siapkan', $pengiriman) }}">

                    @csrf

                    <h3 class="kirim-section-title">
                        Persiapan Barang
                    </h3>

                    <p class="kirim-full">
                        Pastikan seluruh barang telah dikemas
                        dan siap diserahkan kepada
                        {{ $pengiriman->namaEkspedisi() }}.
                    </p>

                    <div class="kirim-full">
                        <button type="submit" class="kirim-tombol">
                            <i class="bi bi-box-seam"></i>
                            Barang Siap Dikirim
                        </button>
                    </div>

                </form>

            @elseif(
                    $tahapEkspedisi === \App\Models\Pengiriman::SIAP
                    && $pengiriman->pesanan->status_pesanan === 'Diproses'
                    && !$pengiriman->memilikiResi()
                )

                <form class="kirim-form" method="POST" action="{{ route('admin.pengiriman.kirim-ekspedisi', $pengiriman) }}"
                    onsubmit="return confirm('Pastikan barang sudah diserahkan kepada ekspedisi. Lanjutkan?')">

                    @csrf

                    <input type="hidden" name="simulasi" value="0">

                    <h3 class="kirim-section-title">
                        Pengiriman Aktual
                    </h3>

                    <p class="kirim-full">
                        Masukkan nomor resi yang diperoleh
                        setelah barang diserahkan kepada
                        {{ $pengiriman->namaEkspedisi() }}.
                    </p>

                    <label class="kirim-full">
                        Nomor resi ekspedisi

                        <input type="text" name="nomor_resi" value="{{ old('nomor_resi') }}" minlength="5" maxlength="100"
                            pattern="[A-Za-z0-9\-]{5,100}" placeholder="Masukkan nomor resi asli" required>
                    </label>

                    <div class="kirim-full">
                        <button type="submit" class="kirim-tombol">
                            <i class="bi bi-truck"></i>
                            Konfirmasi Pengiriman
                        </button>
                    </div>

                </form>

                @if(config('services.rajaongkir.simulasi_pengiriman'))

                    <form class="kirim-form" method="POST" action="{{ route('admin.pengiriman.kirim-ekspedisi', $pengiriman) }}"
                        onsubmit="return confirm('Buat pengiriman simulasi untuk demonstrasi?')">

                        @csrf

                        <input type="hidden" name="simulasi" value="1">

                        <h3 class="kirim-section-title">
                            Pengiriman Simulasi
                        </h3>

                        <div class="kirim-alert kirim-alert-warning kirim-full">
                            <i class="bi bi-info-circle"></i>
                            <span>
                                Khusus demonstrasi sistem.
                                Tidak melakukan booking, pickup,
                                atau pengiriman barang asli.
                            </span>
                        </div>

                        <div class="kirim-full">
                            <button type="submit" class="kirim-tombol">
                                <i class="bi bi-box-seam"></i>
                                Buat Resi Simulasi
                            </button>
                        </div>

                    </form>

                @endif

            @elseif(
                    $tahapEkspedisi === \App\Models\Pengiriman::PERJALANAN
                    && $pengiriman->pesanan->status_pesanan === 'Dikirim'
                    && $pengiriman->memilikiResi()
                )

                <form class="kirim-form" method="POST" action="{{ route('admin.pengiriman.sampai-ekspedisi', $pengiriman) }}"
                    onsubmit="return confirm('Konfirmasi perubahan status barang sampai?')">

                    @csrf

                    <h3 class="kirim-section-title">
                        Konfirmasi Barang Sampai
                    </h3>

                    <p class="kirim-full">
                        @if($pengiriman->simulasi_pengiriman)
                            Lanjutkan simulasi ke tahap barang sampai.
                        @else
                            Pastikan ekspedisi telah mengonfirmasi
                            bahwa barang sampai di alamat tujuan.
                        @endif
                    </p>

                    <div class="kirim-full">
                        <button type="submit" class="kirim-tombol">
                            <i class="bi bi-check-circle"></i>

                            {{ $pengiriman->simulasi_pengiriman
                            ? 'Simulasikan Barang Sampai'
                            : 'Konfirmasi Barang Sampai' }}
                        </button>
                    </div>

                </form>

            @elseif($tahapEkspedisi === \App\Models\Pengiriman::SAMPAI)

                <div class="kirim-alert kirim-alert-success">
                    <i class="bi bi-check-circle"></i>
                    <span>
                        {{ $pengiriman->simulasi_pengiriman
                            ? 'Simulasi barang sampai telah dicatat.'
                            : 'Konfirmasi barang sampai telah dicatat.' }}

                        Menunggu konfirmasi penerimaan pelanggan.
                    </span>
                </div>

            @endif

        @else

            <div class="kirim-alert kirim-alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <span>
                    Informasi ekspedisi tidak valid.
                    Pengiriman tidak dapat dilanjutkan.
                </span>
            </div>

        @endif

        @if($pengiriman->menggunakanEkspedisi() && ($aktif = $pengiriman->kendala->firstWhere('diselesaikan_at', null)))

            <form class="kirim-form" method="POST" action="{{ route('admin.pengiriman.tindak-lanjut', $pengiriman) }}">

                @csrf

                <input type="hidden" name="kendala_id" value="{{ $aktif->id }}">

                <h3 class="kirim-section-title">
                    Tindak Lanjut Kendala
                </h3>

                <label class="kirim-full">
                    Tindak lanjut

                    <textarea name="penyelesaian" maxlength="1000" placeholder="Jelaskan tindak lanjut kendala..."
                        required>{{ old('penyelesaian') }}</textarea>
                </label>

                <div class="kirim-full">
                    <button type="submit" class="kirim-tombol">
                        <i class="bi bi-check-circle"></i>
                        Simpan Tindak Lanjut
                    </button>
                </div>

            </form>

        @endif

    @else

        <div class="kirim-alert kirim-alert-warning">
            <i class="bi bi-info-circle"></i>
            <span>
                Alur operasional pengiriman belum tersedia
                pada database ini.
            </span>
        </div>

    @endif

</section>