@extends('layouts.admin')

@section('judul', 'Kuesioner')
@section('subjudul', 'Satu daftar pertanyaan untuk semua mahasiswa')

@section('konten')
@php
    $soal = old('soal', $daftar->map->only(['id', 'untuk', 'jenis', 'teks', 'aktif'])->all());
    $terjawab = $daftar->filter(fn ($p) => $p->jawaban->isNotEmpty())->pluck('id');
@endphp

<form method="POST" action="{{ route('admin.kuesioner.simpan') }}">
    @csrf

    <div id="daftar-soal">
        @foreach ($soal as $i => $s)
            @include('admin.kuesioner-soal', ['i' => $i, 's' => $s, 'kunci' => $terjawab->contains((int) ($s['id'] ?? 0))])
        @endforeach
    </div>

    <p class="mb-2 text-xs text-abu">Pertanyaan yang sudah dijawab tidak benar-benar terhapus, hanya menjadi nonaktif.</p>
    <div class="mb-4 flex flex-wrap gap-2">
        <x-tombol type="button" gaya="garis" id="tambah">Tambah pertanyaan</x-tombol>
        <x-tombol>Simpan semua pertanyaan</x-tombol>
    </div>
</form>

<template id="cetakan">
    @include('admin.kuesioner-soal', ['i' => '__i__', 's' => ['aktif' => true], 'kunci' => false])
</template>

<details class="rounded-2xl border border-garis bg-white p-4">
    <summary class="cursor-pointer font-bold">Lihat hasil jawaban (tanpa nama mahasiswa)</summary>

    @foreach ($daftar as $item)
        <div class="mt-3 border-t border-garis pt-3 text-sm">
            <strong class="block wrap-anywhere">{{ $item->teks }}</strong>
            <small class="text-abu">{{ \App\Models\Pertanyaan::UNTUK[$item->untuk] }}, {{ $item->jawaban->count() }} jawaban</small>

            @if ($item->jawaban->isNotEmpty())
                @php($kelompok = $item->untuk === 'pembimbing'
                    ? $item->jawaban->groupBy(fn ($j) => $j->pengajuan->pembimbing?->nama ?? 'Tanpa pembimbing')
                    : collect(['' => $item->jawaban]))

                @foreach ($kelompok as $nama => $jawaban)
                    <div class="mt-2 rounded-xl bg-latar px-3 py-2">
                        @if ($nama)
                            <strong class="block">{{ $nama }}</strong>
                        @endif

                        @if ($item->jenis === 'nilai')
                            Rata-rata <strong>{{ number_format($jawaban->avg('nilai'), 1, ',', '.') }}</strong> dari 5
                        @else
                            @foreach ($jawaban->shuffle() as $j)
                                <p class="whitespace-pre-line wrap-anywhere">- {{ $j->isian }}</p>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            @endif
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