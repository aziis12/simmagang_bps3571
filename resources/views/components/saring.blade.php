@props(['href', 'aktif' => false])

<a href="{{ $href }}" @class([
    'rounded-full border px-4 py-1.5 text-sm font-semibold',
    'border-biru bg-biru text-white' => $aktif,
    'border-garis bg-white text-biru' => ! $aktif,
])>{{ $slot }}</a>