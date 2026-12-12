@props(['judul' => null])

<div {{ $attributes->class('kartu mb-5 rounded-2xl border border-garis bg-white p-5 shadow-sm') }}>
    @if ($judul)
        <h3 class="mb-2 text-lg font-bold">{{ $judul }}</h3>
    @endif
    {{ $slot }}
</div>