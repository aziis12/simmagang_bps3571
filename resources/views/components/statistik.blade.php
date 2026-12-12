@props([
    'label',
    'angka',
    'ikon' => null,
    'gaya' => 'ikon',
    'warna' => 'biru',
    'href' => null,
    'aktif' => false,
    'catatan' => null,
])

@php
    [$latar, $angkaWarna, $labelWarna] = match ($warna) {
        'hijau' => ['bg-green-50', 'text-green-700', 'text-green-800'],
        'kuning' => ['bg-amber-50', 'text-amber-700', 'text-amber-800'],
        'merah' => ['bg-red-50', 'text-red-700', 'text-red-800'],
        default => ['bg-biru-muda', 'text-biru-tua', 'text-biru-tua'],
    };

    $ikonWarna = match ($warna) {
        'hijau' => 'text-green-700',
        'kuning' => 'text-amber-700',
        'merah' => 'text-red-700',
        default => 'text-biru',
    };
@endphp

@if ($gaya === 'ubin')
    <div {{ $attributes->class(['rounded-xl p-4 text-center', $latar]) }}>
        <strong class="block text-3xl {{ $angkaWarna }}">{{ $angka }}</strong>
        <small class="{{ $labelWarna }}">{{ $label }}</small>
    </div>
@elseif ($gaya === 'tautan')
    <a href="{{ $href }}" {{ $attributes->class([
        'angkat block rounded-2xl border bg-white p-4 shadow-sm',
        'border-biru ring-2 ring-biru-muda' => $aktif,
        'border-garis' => ! $aktif,
    ]) }}>
        <div class="flex items-center gap-2 text-sm text-abu">
            @if ($ikon)
                <i class="bi bi-{{ $ikon }} {{ $ikonWarna }}"></i>
            @endif
            {{ $label }}
        </div>
        <strong class="text-2xl">{{ $angka }}</strong>
        @if ($catatan)
            <small class="block text-xs text-abu">{{ $catatan }}</small>
        @endif
    </a>
@else
    <div {{ $attributes->class('angkat flex items-center gap-4 rounded-2xl border border-garis bg-white p-5 shadow-sm') }}>
        <div class="grid size-12 flex-none place-items-center rounded-xl bg-biru-muda text-2xl text-biru">
            <i class="bi bi-{{ $ikon }}"></i>
        </div>
        <div>
            <strong class="block text-2xl leading-tight">{{ $angka }}</strong>
            <p class="text-abu">{{ $label }}</p>
        </div>
    </div>
@endif