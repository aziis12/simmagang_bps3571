@use('App\Models\Situs')

{{-- Persyaratan --}}
<section id="syarat" class="scroll-mt-24 bg-biru-muda px-6 py-12 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-8 md:gap-12 md:grid-cols-2">
        <div data-muncul>
            <h2 class="heading-3">Siapkan berkas magangmu</h2>
            <p class="body-3 mt-4 text-abu">Periode magang minimal <strong>2 bulan</strong>. Semua berkas berbentuk PDF, maksimal 2 MB per berkas.</p>
        </div>
        <ul class="space-y-3">
            @foreach ($berkas as [$ikon, $judul, $isi, $tanda])
                <li class="flex items-center gap-4 rounded-2xl bg-white p-4" data-muncul>
                    <span class="grid size-12 flex-none place-items-center rounded-full bg-biru-muda text-2xl text-biru"><i class="ph {{ $ikon }}"></i></span>
                    <span class="flex-1">
                        <strong class="title-2 block">{{ $judul }}</strong>
                        <span class="body-6 block text-abu">{{ $isi }}</span>
                    </span>
                    <span class="caption-3 {{ $tanda === 'Wajib' ? 'text-biru' : 'text-abu' }}">{{ $tanda }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Tentang BPS --}}
<section class="mx-auto grid max-w-6xl items-center gap-8 px-6 pt-12 md:gap-12 md:pt-24 md:grid-cols-2">
    <div data-muncul>
        @if ($tentang)
            <img src="{{ $tentang }}" alt="Kantor BPS Kota Kediri" class="aspect-4/3 w-full rounded-2xl object-cover">
        @else
            <div class="grid aspect-4/3 place-items-center rounded-2xl bg-biru-muda text-9xl text-biru"><i class="ph ph-buildings"></i></div>
        @endif
    </div>
    <div data-muncul>
        <h2 class="heading-3">{{ Situs::ambil('tentang_judul') }}</h2>
        <p class="body-3 mt-4 whitespace-pre-line text-abu">{{ Situs::ambil('tentang_isi') }}</p>
    </div>
</section>

{{-- Kontak --}}
<section id="kontak" class="mx-auto max-w-6xl scroll-mt-24 px-6 py-12 md:py-24">
    <h2 class="heading-3 mb-6 md:mb-8 text-center" data-muncul>Hubungi BPS Kota Kediri</h2>
    <div class="grid gap-6 text-center sm:grid-cols-2 md:gap-8 lg:grid-cols-4">
        <div data-muncul>
            <i class="ph ph-map-pin text-3xl text-biru"></i>
            <p class="body-3 mt-2 wrap-anywhere">{{ $alamat }}</p>
        </div>
        <div data-muncul>
            <i class="ph ph-phone text-3xl text-biru"></i>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $telepon) }}" class="body-3 mt-2 block wrap-anywhere">{{ $telepon }}</a>
        </div>
        <div data-muncul>
            <i class="ph ph-envelope-simple text-3xl text-biru"></i>
            <a href="mailto:{{ $surel }}" class="body-3 mt-2 block wrap-anywhere">{{ $surel }}</a>
        </div>
        <div data-muncul>
            <i class="ph ph-globe text-3xl text-biru"></i>
            @if ($webUrl)
                <a href="{{ $webUrl }}" target="_blank" rel="noopener" class="body-3 mt-2 block wrap-anywhere">{{ $web }}</a>
            @endif
        </div>
    </div>

    <iframe src="{{ $peta }}&output=embed" title="Peta kantor BPS Kota Kediri" loading="lazy"
        class="mt-8 h-64 md:mt-12 md:h-80 w-full rounded-2xl border border-garis" data-muncul></iframe>
</section>