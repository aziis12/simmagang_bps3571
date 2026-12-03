@props(['merah' => false])

<div {{ $attributes->class([
    'my-3 rounded-xl px-4 py-3 text-sm',
    'bg-amber-100 text-amber-900' => ! $merah,
    'bg-red-100 text-red-900' => $merah,
]) }}>
    {{ $slot }}
</div>