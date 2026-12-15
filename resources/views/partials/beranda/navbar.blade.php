{{-- Navbar --}}
<header class="fixed inset-x-0 top-3 z-50 flex justify-center px-4">
    <div class="flex w-full items-center justify-between gap-6 rounded-full border border-white bg-white/75 py-2 pr-2 pl-6 shadow-sm backdrop-blur-md lg:w-auto">
        <a href="{{ route('beranda') }}" class="relative flex items-center gap-2">
            @if ($logo)
               <img src="{{ $logo }}" alt="" data-tanpa-skeleton class="size-8 rounded-lg object-contain">
            @else
                <span class="absolute -left-2 size-6 rotate-45 rounded-sm bg-[#8fdcf7]"></span>
            @endif
            <strong class="button-md relative tracking-widest">SIMMAGANG</strong>
        </a>

        <nav class="hidden lg:flex" aria-label="Menu utama">
            @foreach ($menu as $id => $nama)
                <a href="#{{ $id }}" class="menu-atas body-5 rounded-full px-3 py-2 hover:bg-biru-muda">{{ $nama }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @guest
                <span class="max-sm:hidden"><a href="{{ route('login') }}" class="btn button-sm">Masuk</a></span>
                <a href="{{ route('daftar') }}" class="btn btn-biru button-sm">Daftar</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-biru button-sm">Dashboard</a>
            @endguest

            <button type="button" id="tombol-menu" class="grid size-10 cursor-pointer place-items-center rounded-full lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="panel">
                <span class="flex w-5 flex-col gap-1">
                    <span class="garis-menu garis-1 h-0.5 rounded-full bg-teks"></span>
                    <span class="garis-menu garis-2 h-0.5 rounded-full bg-teks"></span>
                    <span class="garis-menu garis-3 h-0.5 rounded-full bg-teks"></span>
                </span>
            </button>
        </div>
    </div>
</header>

<div id="panel" class="fixed inset-0 z-40 flex flex-col gap-2 bg-white/95 px-8 pt-24 backdrop-blur-xl lg:hidden">
    @foreach ($menu as $id => $nama)
        <a href="#{{ $id }}" class="heading-3 py-2" style="--jeda: {{ $loop->index * 60 }}ms">{{ $nama }}</a>
    @endforeach
    @guest
        <a href="{{ route('login') }}" class="heading-3 py-2 text-biru" style="--jeda: 300ms">Masuk</a>
    @endguest
</div>