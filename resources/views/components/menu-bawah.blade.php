@props(['ke', 'ikon', 'aktif' => $ke, 'kunci' => null])

<a href="{{ route($ke) }}" @class([
    'relative flex flex-1 flex-col items-center rounded-xl p-1.5 text-xs font-semibold',
    'bg-biru-muda text-biru' => request()->routeIs($aktif),
    'text-abu' => ! request()->routeIs($aktif),
])>
    <i class="bi bi-{{ $ikon }} text-xl"></i>
    <span>{{ $slot }}</span>
    @if ($kunci)
        @include('partials.angka', ['kunci' => $kunci, 'posisi' => 'absolute top-0 right-[18%]'])
    @endif
</a>