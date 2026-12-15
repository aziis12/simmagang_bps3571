@props(['ke', 'ikon', 'aktif' => $ke, 'kunci' => null])

<a href="{{ route($ke) }}" @class([
    'flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[15px] font-semibold',
    'bg-biru text-white' => request()->routeIs($aktif),
    'text-abu hover:bg-biru-muda hover:text-biru' => ! request()->routeIs($aktif),
])>
    <i class="bi bi-{{ $ikon }} text-lg"></i> {{ $slot }}
    @if ($kunci)
        @include('partials.angka', ['kunci' => $kunci, 'posisi' => 'ml-auto'])
    @endif
</a>