@props(['ke', 'ikon', 'aktif' => $ke, 'kunci' => null])

@php($sekarang = request()->routeIs($aktif))

<a href="{{ route($ke) }}" @if ($sekarang) aria-current="page" @endif @class([
    'relative flex min-w-0 flex-1 flex-col items-center gap-0.5 pt-1.5 pb-1 text-[11px] font-semibold',
    'text-biru' => $sekarang,
    'text-abu' => ! $sekarang,
])>
    <span @class([
        'grid h-8 w-14 place-items-center rounded-full text-xl',
        'bg-biru-muda' => $sekarang,
    ])>
        <i class="bi bi-{{ $ikon }}{{ $sekarang ? '-fill' : '' }}"></i>
    </span>
    <span class="max-w-full truncate">{{ $slot }}</span>
    @if ($kunci)
        @include('partials.angka', ['kunci' => $kunci, 'posisi' => 'absolute top-0.5 right-[calc(50%-1.75rem)]'])
    @endif
</a>