@props(['href' => null, 'gaya' => 'utama', 'kecil' => false])

@php
    $kelas = [
        'inline-block cursor-pointer rounded-xl border-2 text-center font-semibold disabled:cursor-wait disabled:opacity-60',
        'px-5 py-2' => ! $kecil,
        'px-3.5 py-1 text-sm' => $kecil,
        'border-biru bg-biru text-white hover:bg-biru-tua' => $gaya === 'utama',
        'border-biru text-biru hover:bg-biru-muda' => $gaya === 'garis',
        'border-white bg-white text-biru-tua' => $gaya === 'putih',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class($kelas) }}>{{ $slot }}</button>
@endif