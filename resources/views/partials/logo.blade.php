@php($logoSitus = \App\Models\Situs::gambar('logo'))

<a href="{{ route('beranda') }}" class="flex items-center gap-2.5 text-teks">
    @if ($logoSitus)
        <img src="{{ $logoSitus }}" alt="Logo" data-tanpa-skeleton class="size-10 flex-none rounded-xl object-contain">
    @else
        <span class="grid size-10 place-items-center rounded-xl bg-biru text-xl text-white">
            <i class="bi bi-mortarboard-fill"></i>
        </span>
    @endif
    <span class="leading-tight">
        <strong class="block tracking-wide">SIMMAGANG</strong>
        <small class="block text-xs text-abu">BPS Kota Kediri</small>
    </span>
</a>