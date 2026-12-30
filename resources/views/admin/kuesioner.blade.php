@extends('layouts.admin')

@section('judul', 'Kuesioner')
@section('subjudul', 'Pertanyaan dan pilihan jawaban')

@section('konten')
@php
    $soal = old('soal', $daftar->map(fn ($p) => [
        'id' => $p->id,
        'teks' => $p->teks,
        'jenis' => $p->jenis,
        'opsi' => implode("\n", $p->opsi),
        'aktif' => $p->aktif,
    ])->all());
@endphp

<form method="POST" action="{{ route('admin.kuesioner.simpan') }}">
    @csrf

    <div id="daftar-soal">
        @foreach ($soal as $i => $s)
            @include('admin.kuesioner-soal', ['i' => $i, 's' => $s])
        @endforeach
    </div>

    <p class="mb-2 text-xs text-abu">Pertanyaan yang sudah dijawab tidak benar-benar terhapus, hanya menjadi nonaktif.</p>
    <div class="mb-4 flex flex-wrap gap-2">
        <x-tombol type="button" gaya="garis" id="tambah">Tambah pertanyaan</x-tombol>
        <x-tombol>Simpan semua pertanyaan</x-tombol>
    </div>
</form>

<template id="cetakan">
    @include('admin.kuesioner-soal', ['i' => '__i__', 's' => ['aktif' => true]])
</template>

<details class="rounded-2xl border border-garis bg-white p-4">
    <summary class="cursor-pointer font-bold">Lihat hasil jawaban (tanpa nama mahasiswa)</summary>

    @foreach ($daftar as $item)
        <div class="mt-3 border-t border-garis pt-3 text-sm">
            <strong class="block wrap-anywhere">{{ $item->teks }}</strong>
            @foreach ($item->opsi as $opsi)
                <p class="flex justify-between gap-3">
                    <span class="wrap-anywhere">{{ $opsi }}</span>
                    <strong>{{ $item->jawaban->where('isian', $opsi)->count() }}</strong>
                </p>
            @endforeach
        </div>
    @endforeach
</details>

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