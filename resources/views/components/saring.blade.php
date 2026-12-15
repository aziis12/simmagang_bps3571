@props(['href', 'aktif' => false])

<a href="{{ $href }}" @class([
    'inline-flex min-h-9 items-center rounded-full border px-3.5 py-1 text-sm font-semibold',
    'border-biru bg-biru text-white' => $aktif,
    'border-garis bg-white text-biru' => ! $aktif,
])>{{ $slot }}</a>