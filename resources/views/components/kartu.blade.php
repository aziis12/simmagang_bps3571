@props(['judul' => null])

<div {{ $attributes->class('mb-3 rounded-2xl border border-garis bg-white p-4 md:mb-4 md:p-5') }}>
    @if ($judul)
        <h3 class="mb-3 text-base font-bold">{{ $judul }}</h3>
    @endif
    {{ $slot }}
</div>