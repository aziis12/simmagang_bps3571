@extends('layouts.admin')

@section('judul', 'Kuesioner')
@section('subjudul', 'Evaluasi pelaksanaan magang')

@section('konten')
@php
    $soal = old('soal', $daftar->map(fn ($p) => [
        'id' => $p->id,
        'aspek' => $p->aspek,
        'teks' => $p->teks,
        'jenis' => $p->jenis,
        'aktif' => $p->aktif,
    ])->all());
@endphp

<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route('admin.kuesioner')" :aktif="true">Pertanyaan</x-saring>
    <x-saring :href="route('admin.kuesioner', ['lihat' => 'jawaban'])">Hasil jawaban</x-saring>
</div>

<form method="POST" action="{{ route('admin.kuesioner.simpan') }}">
    @csrf

    <div id="daftar-soal">
        @foreach ($soal as $i => $s)
            @include('admin.kuesioner-soal', ['i' => $i, 's' => $s])
        @endforeach
    </div>

    <datalist id="daftar-aspek">
        @foreach ($daftar->pluck('aspek')->unique() as $aspek)
            <option value="{{ $aspek }}"></option>
        @endforeach
    </datalist>

    <p class="mb-2 text-xs text-abu">Pertanyaan yang sudah dijawab hanya menjadi nonaktif saat dihapus, dan bentuk jawabannya tidak bisa diubah.</p>
    <div class="mb-4 flex flex-wrap gap-2">
        <x-tombol type="button" gaya="garis" id="tambah">Tambah pertanyaan</x-tombol>
        <x-tombol>Simpan semua pertanyaan</x-tombol>
    </div>
</form>

<template id="cetakan">
    @include('admin.kuesioner-soal', ['i' => '__i__', 's' => ['aktif' => true]])
</template>

<script>
    (() => {
        const daftar = document.getElementById('daftar-soal');
        const cetakan = document.getElementById('cetakan').innerHTML;
        let nomor = Date.now();

        const tambah = () => daftar.insertAdjacentHTML('beforeend', cetakan.replaceAll('__i__', nomor++));

        document.getElementById('tambah').addEventListener('click', tambah);
        daftar.addEventListener('click', (e) => e.target.matches('[data-hapus]') && e.target.closest('[data-soal]').remove());

        if (!daftar.children.length) tambah();
    })();
</script>
@endsection