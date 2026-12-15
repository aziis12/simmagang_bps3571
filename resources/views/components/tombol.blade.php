@props(['href' => null, 'gaya' => 'utama', 'kecil' => false, 'untuk' => null])

@php
    $kelas = [
        'tombol inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 text-center font-semibold disabled:cursor-wait disabled:opacity-60',
        'min-h-11 px-5 py-2' => ! $kecil,
        'min-h-9 px-3.5 py-1 text-sm' => $kecil,
        'border-biru bg-biru text-white hover:bg-biru-tua' => $gaya === 'utama',
        'border-biru text-biru hover:bg-biru-muda' => $gaya === 'garis',
        'border-white bg-white text-biru-tua' => $gaya === 'putih',
        'border-white text-white hover:bg-white/10' => $gaya === 'garis-putih',
        'border-amber-600 bg-amber-600 text-white hover:bg-amber-700' => $gaya === 'kuning',
        'border-red-700 bg-red-700 text-white hover:bg-red-800' => $gaya === 'merah',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@elseif ($untuk)
    <label for="{{ $untuk }}" {{ $attributes->class($kelas) }}>{{ $slot }}</label>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class($kelas) }}>{{ $slot }}</button>
@endif