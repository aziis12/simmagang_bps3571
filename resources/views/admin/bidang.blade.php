@extends('layouts.admin')

@section('judul', 'Bidang')
@section('subjudul', 'Bidang kerja yang bisa dipilih mahasiswa')

@section('konten')
@php
    $kolom = 'block w-full rounded-xl border border-garis bg-white px-3 py-2.5 text-base focus:border-biru focus:outline-3 focus:outline-biru-muda';
@endphp

<x-kartu judul="Tambah Bidang">
    <form method="POST" action="{{ route('admin.bidang.store') }}" class="mt-3 grid gap-3">
        @csrf
        <input type="text" name="nama" placeholder="Nama bidang" aria-label="Nama bidang" maxlength="100" required value="{{ old('nama') }}" class="{{ $kolom }}">
        <textarea name="deskripsi" rows="2" maxlength="300" placeholder="Deskripsi singkat (boleh kosong, tampil di landing page)" aria-label="Deskripsi" class="{{ $kolom }}">{{ old('deskripsi') }}</textarea>
        <div><x-tombol>Tambah</x-tombol></div>
    </form>
</x-kartu>

<x-kartu :judul="'Daftar Bidang ('.$daftar->count().')'">
    @forelse ($daftar as $item)
        <div class="mt-4 rounded-xl border border-garis p-4">
            <form method="POST" action="{{ route('admin.bidang.update', $item) }}" id="ubah-{{ $item->id }}" class="grid gap-3">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $item->nama }}" aria-label="Nama bidang" maxlength="100" required class="{{ $kolom }}">
                <textarea name="deskripsi" rows="2" maxlength="300" placeholder="Deskripsi singkat (boleh kosong)" aria-label="Deskripsi" class="{{ $kolom }}">{{ $item->deskripsi }}</textarea>
            </form>

            <form method="POST" action="{{ route('admin.bidang.destroy', $item) }}" id="hapus-{{ $item->id }}" hidden>
                @csrf
                @method('DELETE')
            </form>

            <div class="mt-3 flex flex-wrap items-center gap-3">
                <label class="flex cursor-pointer items-center gap-2 text-sm">
                    <input type="checkbox" name="aktif" value="1" form="ubah-{{ $item->id }}" class="size-4" @checked($item->aktif)> Aktif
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
        <p class="mt-3 text-abu">Belum ada bidang.</p>
    @endforelse
</x-kartu>
@endsection