@extends('layouts.admin')

@section('judul', 'Bidang')
@section('subjudul', 'Bidang kerja yang bisa dipilih mahasiswa')

@section('konten')
@php
    $kolom = 'block min-h-11 w-full rounded-xl border border-garis bg-white px-3 py-2 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
@endphp

<x-kartu judul="Tambah bidang">
    <form method="POST" action="{{ route('admin.bidang.store') }}" class="flex gap-2.5">
        @csrf
        <input type="text" name="nama" placeholder="Nama bidang" aria-label="Nama bidang" maxlength="100" required value="{{ old('nama') }}" class="{{ $kolom }} min-w-0 flex-1">
        <x-tombol>Tambah</x-tombol>
    </form>
</x-kartu>

<x-kartu :judul="'Daftar bidang ('.$daftar->count().')'">
    @forelse ($daftar as $item)
        <div class="mb-2.5 rounded-xl border border-garis p-3 last:mb-0">
            <form method="POST" action="{{ route('admin.bidang.update', $item) }}" id="ubah-{{ $item->id }}">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $item->nama }}" aria-label="Nama bidang" maxlength="100" required class="{{ $kolom }}">
            </form>

            <form method="POST" action="{{ route('admin.bidang.destroy', $item) }}" id="hapus-{{ $item->id }}" hidden>
                @csrf
                @method('DELETE')
            </form>

            <div class="mt-2.5 flex flex-wrap items-center gap-3">
                <label class="flex min-h-9 cursor-pointer items-center gap-2 text-sm">
                    <input type="checkbox" name="aktif" value="1" form="ubah-{{ $item->id }}" class="size-5 accent-biru" @checked($item->aktif)> Aktif
                </label>

                <small class="text-abu">{{ $item->pengajuan_count }} pengajuan</small>

                <div class="ml-auto flex gap-2">
                    <x-tombol gaya="garis" kecil form="ubah-{{ $item->id }}">Simpan</x-tombol>
                    <x-tombol gaya="merah" kecil form="hapus-{{ $item->id }}"
                        onclick="return confirm('Hapus bidang ini?')">Hapus</x-tombol>
                </div>
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada bidang.</p>
    @endforelse
</x-kartu>
@endsection