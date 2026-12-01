@extends('layouts.admin')

@section('judul', 'Bidang')
@section('subjudul', 'Pilihan bidang untuk mahasiswa')

@section('konten')
<div class="kartu">
    <h3>Tambah Bidang</h3>
    <form method="POST" action="{{ route('admin.bidang.store') }}" class="baris">
        @csrf
        <input type="text" name="nama" placeholder="Nama bidang" required>
        <button type="submit" class="tombol">Tambah</button>
    </form>
</div>

<div class="kartu">
    <h3>Daftar Bidang</h3>
    @foreach ($daftar as $item)
        <form method="POST" action="{{ route('admin.bidang.update', $item) }}" class="baris">
            @csrf
            @method('PUT')
            <input type="text" name="nama" value="{{ $item->nama }}" required>
            <label class="centang">
                <input type="checkbox" name="aktif" value="1" @checked($item->aktif)> Aktif
            </label>
            <button type="submit" class="tombol garis">Simpan</button>
        </form>
    @endforeach
</div>
@endsection