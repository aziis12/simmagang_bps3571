@use('App\Models\Situs')

{{-- Hero --}}
<section class="bg-biru-muda">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 md:gap-12 pt-24 lg:grid-cols-[1.3fr_1fr] lg:pt-32">
        <div class="text-center lg:text-left">
            <p class="body-5 mb-4 inline-flex items-center gap-2 rounded-full bg-white px-3 py-2">
                <span class="size-2 rounded-full {{ $penuh ? 'bg-red-500' : 'bg-green-500' }}"></span>
                {{ $penuh ? 'Kuota magang sedang penuh' : 'Penerimaan magang dibuka' }}
            </p>
            <h1 class="heading-1 judul-hero mx-auto max-w-[680px] lg:mx-0">{{ Situs::ambil('hero_judul') }}</h1>
            <p class="title-2 mx-auto mt-6 max-w-[680px] text-abu lg:mx-0">{{ Situs::ambil('hero_deskripsi') }}</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                <a href="{{ $ajakanUrl }}" class="btn btn-biru button-md">{{ $ajakanTeks }}</a>
                <a href="#cara" class="button-md inline-flex items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-full bg-white text-xl text-biru shadow-sm"><i class="ph ph-arrow-down"></i></span>
                    Lihat cara daftar
                </a>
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
                <img src="{{ $hero }}" alt="" data-tanpa-skeleton class="relative mx-auto h-80 w-4/5 lg:h-112 rounded-t-full object-cover">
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

            <div class="melayang absolute top-44 left-0 flex items-center gap-3 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                <span class="grid size-8 place-items-center rounded-lg bg-biru text-white"><i class="ph ph-hand-waving"></i></span>
                <span class="caption-3">Ayo<br>magang!</span>
            </div>
            <div class="melayang-lambat absolute top-20 right-0 grid size-16 place-items-center rounded-2xl bg-[#29b9e7] text-3xl text-white shadow-lg">
                <i class="ph ph-chart-bar"></i>
            </div>
            <div class="melayang-lambat absolute bottom-16 left-0 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                <p class="caption-3">Tambah pengalaman</p>
                <p class="body-6 text-abu">Bersama BPS</p>
            </div>
            <div class="melayang absolute top-56 right-0 flex items-center gap-2 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                <i class="ph ph-lightbulb text-2xl text-biru"></i>
                <span class="caption-3">Belajar olah data</span>
            </div>
        </div>
    </div>

    <svg class="relative -mt-6 block h-12 md:-mt-12 md:h-24 w-full text-white" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M600,112.77C268.63,112.77,0,65.52,0,7.23V120H1200V7.23C1200,65.52,931.37,112.77,600,112.77Z" fill="currentColor"/>
    </svg>
</section>