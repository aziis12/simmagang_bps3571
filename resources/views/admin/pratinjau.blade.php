@extends('layouts.admin')

@section('judul', 'Pratinjau')
@section('subjudul', $judul)

@section('konten')
<x-kartu>
    <div class="flex flex-wrap gap-2">
        <x-tombol gaya="garis" :href="$kembali"><i class="bi bi-arrow-left"></i> Kembali</x-tombol>
        <x-tombol :href="$unduh"><i class="bi bi-download"></i> {{ $tombol }}</x-tombol>
    </div>

    @if (count($tautan) > 1)
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($tautan as $label => $url)
                <x-tombol gaya="garis" kecil :href="$url" target="bingkai">{{ $label }}</x-tombol>
            @endforeach
        </div>
    @endif

    <p class="mt-2 text-xs text-abu">Geser ke samping untuk melihat seluruh tabel. Tata letak halaman di PDF bisa sedikit berbeda.</p>
</x-kartu>

<div class="overflow-x-auto rounded-2xl border border-garis bg-white">
    <iframe name="bingkai" title="{{ $judul }}" src="{{ reset($tautan) }}"
        class="block h-[75dvh] w-full min-w-[1000px] bg-white p-3"></iframe>
</div>
@endsection