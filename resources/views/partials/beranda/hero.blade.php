@use('App\Models\Situs')

<style>
    .foto-hero { aspect-ratio: 4 / 5; height: auto; object-fit: cover; object-position: top; }
    .kartu { position: absolute; z-index: 10; }
    .kartu-ayo { top: 30%; left: 0; }
    .kartu-grafik { top: 1rem; right: 0; width: 3rem; height: 3rem; font-size: 1.5rem; }
    .kartu-pengalaman { bottom: 2.5rem; left: 0; }
    .kartu-data { top: 54%; right: 0; }
    .kartu-ayo, .kartu-pengalaman, .kartu-data { padding: .5rem; }
    @media (min-width: 800px) {
        .kartu-pengalaman { bottom: 3.5rem; }
    }
    @media (min-width: 1024px) {
        .kartu-ayo { top: 11rem; }
        .kartu-grafik { top: 5rem; width: 4rem; height: 4rem; font-size: 1.875rem; }
        .kartu-pengalaman { bottom: 4rem; }
        .kartu-data { top: 14rem; }
        .kartu-ayo, .kartu-pengalaman, .kartu-data { padding: .75rem; }
    }
</style>

{{-- Hero --}}
<section class="bg-biru-muda">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 md:gap-12 pt-24 lg:grid-cols-[1.3fr_1fr] lg:pt-32">
        <div class="text-center lg:text-left">
            <p class="body-5 mb-4 inline-flex items-center gap-2 rounded-full bg-white px-3 py-2">
                <span class="size-2 rounded-full {{ $penuh ? 'bg-red-500' : 'bg-green-500' }}"></span>
                {{ $penuh ? 'Peserta magang bulan ini sudah cukup' : 'Penerimaan magang dibuka' }}
            </p>
            <h1 class="heading-1 judul-hero mx-auto max-w-[680px] lg:mx-0">{{ Situs::ambil('hero_judul') }}</h1>
            <p class="title-2 mx-auto mt-6 max-w-[680px] text-abu lg:mx-0">{{ Situs::ambil('hero_deskripsi') }}</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                <a href="{{ $ajakanUrl }}" class="btn btn-biru button-md">{{ $ajakanTeks }}</a>

                {{-- Muncul hanya kalau admin sudah mengunggah panduan --}}
                @if (Situs::panduan())
                    <a href="{{ route('panduan') }}" target="_blank" rel="noopener" class="btn btn-garis button-md">
                        <i class="ph ph-book-open text-xl"></i> Lihat Panduan Pengajuan
                    </a>
                @endif
            </div>

            <p class="body-6 mt-6 text-abu">
                @if ($pesertaAktif > 0)
                    {{ $pesertaAktif }} peserta sedang magang.
                @endif
                @if ($sisa !== null)
                    Sisa kuota {{ $sisa }} orang.
                @endif
            </p>
        </div>

        <div class="relative mx-auto w-full max-w-md" aria-hidden="true">
            <div class="absolute inset-x-8 top-8 bottom-0 rounded-t-full bg-[#bfe6f7]"></div>

            @if ($hero)
                {{-- Rasio 4:5 di semua ukuran layar, dipotong dari bawah supaya kepala tetap utuh --}}
                <img src="{{ $hero }}" alt="" class="foto-hero relative mx-auto block w-4/5 rounded-t-full">
            @else
                <div class="relative mx-auto flex h-80 w-3/5 lg:h-112 min-w-60 flex-col rounded-t-3xl bg-white p-4 shadow-xl">
                    <p class="caption-3 text-abu">Tampilan presensi</p>
                    <p class="heading-3 mt-2">07.52</p>
                    <p class="body-6 text-abu">Senin, hari kerja</p>
                    <div class="relative mt-4 grid h-40 place-items-center rounded-lg bg-biru-muda">
                        <span class="absolute size-32 rounded-full border-2 border-dashed border-biru/40"></span>
                        <i class="ph ph-map-pin text-5xl text-biru"></i>
                    </div>
                    <p class="body-5 mt-4 flex items-center gap-2"><i class="ph ph-check-circle text-xl text-green-600"></i> Di area kantor</p>
                    <p class="btn btn-biru button-sm mt-auto">Presensi masuk</p>
                </div>
            @endif

            {{-- Kartu melayang: di HP dan tablet tiap kartu punya ketinggian sendiri --}}
            <div class="melayang kartu kartu-ayo flex items-center gap-2 rounded-lg bg-white/90 shadow-lg backdrop-blur">
                <span class="grid size-8 place-items-center rounded-lg bg-biru text-white"><i class="ph ph-hand-waving"></i></span>
                <span class="caption-3">Ayo<br>magang!</span>
            </div>
            <div class="melayang-lambat kartu kartu-grafik grid place-items-center rounded-2xl bg-[#29b9e7] text-white shadow-lg">
                <i class="ph ph-chart-bar"></i>
            </div>
            <div class="melayang-lambat kartu kartu-pengalaman rounded-lg bg-white/90 shadow-lg backdrop-blur">
                <p class="caption-3">Tambah pengalaman</p>
                <p class="body-6 text-abu">Bersama BPS</p>
            </div>
            <div class="melayang kartu kartu-data flex items-center gap-2 rounded-lg bg-white/90 shadow-lg backdrop-blur">
                <i class="ph ph-lightbulb text-2xl text-biru"></i>
                <span class="caption-3">Belajar olah data</span>
            </div>
        </div>
    </div>

    <svg class="relative -mt-6 block h-12 md:-mt-12 md:h-24 w-full text-white" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M600,112.77C268.63,112.77,0,65.52,0,7.23V120H1200V7.23C1200,65.52,931.37,112.77,600,112.77Z" fill="currentColor"/>
    </svg>
</section>