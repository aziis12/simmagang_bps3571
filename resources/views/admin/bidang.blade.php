@extends('layouts.admin')

@section('judul', 'Bidang')
@section('subjudul', 'Pilihan bidang untuk mahasiswa')

@section('konten')
@php
    $kolom = 'min-w-0 flex-1 basis-56 rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
@endphp

<x-kartu judul="Tambah Bidang">
    <form method="POST" action="{{ route('admin.bidang.store') }}" class="mt-3 flex flex-wrap items-center gap-2.5">
        @csrf
        <input type="text" name="nama" placeholder="Nama bidang" aria-label="Nama bidang" required class="{{ $kolom }}">
        <x-tombol>Tambah</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Daftar Bidang">
    @foreach ($daftar as $item)
        <form method="POST" action="{{ route('admin.bidang.update', $item) }}" class="mt-3 flex flex-wrap items-center gap-2.5">
            @csrf
            @method('PUT')
            <input type="text" name="nama" value="{{ $item->nama }}" aria-label="Nama bidang" required class="{{ $kolom }}">
            <label class="flex cursor-pointer items-center gap-2 text-sm">
                <input type="checkbox" name="aktif" value="1" class="size-4" @checked($item->aktif)> Aktif
            </label>
            <x-tombol gaya="garis">Simpan</x-tombol>
        </form>
    @endforeach
</x-kartu>
@endsection