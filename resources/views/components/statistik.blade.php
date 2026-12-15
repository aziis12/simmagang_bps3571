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
    <div {{ $attributes->class(['rounded-xl px-3 py-2.5 text-center', $latar]) }}>
        <strong class="block text-2xl leading-tight {{ $angkaWarna }}">{{ $angka }}</strong>
        <small class="text-xs {{ $labelWarna }}">{{ $label }}</small>
    </div>
@elseif ($gaya === 'tautan')
    <a href="{{ $href }}" {{ $attributes->class([
        'angkat block rounded-2xl border bg-white p-3.5',
        'border-biru ring-2 ring-biru-muda' => $aktif,
        'border-garis' => ! $aktif,
    ]) }}>
        <div class="flex items-center gap-1.5 text-xs text-abu">
            @if ($ikon)
                <i class="bi bi-{{ $ikon }} text-sm {{ $ikonWarna }}"></i>
            @endif
            {{ $label }}
        </div>
        <strong class="text-2xl leading-tight">{{ $angka }}</strong>
        @if ($catatan)
            <small class="block text-xs text-abu">{{ $catatan }}</small>
        @endif
    </a>
@else
    <div {{ $attributes->class('flex items-center gap-3 rounded-2xl border border-garis bg-white p-3.5') }}>
        <div class="grid size-11 flex-none place-items-center rounded-xl bg-biru-muda text-xl text-biru">
            <i class="bi bi-{{ $ikon }}"></i>
        </div>
        <div class="min-w-0">
            <strong class="block text-xl leading-tight">{{ $angka }}</strong>
            <p class="truncate text-sm text-abu">{{ $label }}</p>
        </div>
    </div>
@endif