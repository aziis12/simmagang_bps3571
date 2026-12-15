@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan data magang')

@section('konten')
@php
    $statistik = [
        [$jumlahMahasiswa, 'Mahasiswa'],
        [$menunggu, 'Menunggu'],
        [$aktif, 'Peserta aktif'],
    ];

    $chipHariIni = [
        'hadir' => 'Hadir',
        'terlambat' => 'Terlambat masuk',
        'sakit' => 'Sakit',
        'izin' => 'Izin',
        'alpa' => 'Alpa',
        'belum' => 'Belum presensi',
    ];

    $tindakan = [
        [route('admin.pengajuan.index'), 'inbox', 'Pengajuan menunggu', $menunggu],
        [route('admin.logbook', ['saring' => 'menunggu']), 'journal-text', 'Logbook menunggu', $logbookMenunggu],
        [route('admin.absensi', ['lihat' => 'ditinjau']), 'flag', 'Presensi perlu ditinjau', $absenDitandai],
    ];
@endphp

<div class="mb-3 grid grid-cols-3 gap-2.5">
    @foreach ($statistik as [$angka, $label])
        <x-statistik gaya="ubin" :angka="$angka" :label="$label" />
    @endforeach
</div>

<x-kartu judul="Presensi hari ini">
    @if ($hariKerja)
        <div class="flex flex-wrap gap-2">
            @foreach ($chipHariIni as $status => $nama)
                <x-status :jenis="$status">{{ $nama }}: {{ $status === 'terlambat' ? $terlambat : $hariIni->get($status, 0) }}</x-status>
            @endforeach
        </div>
        <a href="{{ route('admin.absensi') }}" class="mt-3 inline-block text-sm font-semibold text-biru">Lihat presensi</a>
    @else
        <p class="text-sm text-abu">Hari ini libur.</p>
    @endif
</x-kartu>

<x-kartu judul="Perlu ditindaklanjuti">
    @foreach ($tindakan as [$tujuan, $ikon, $nama, $jumlah])
        <a href="{{ $tujuan }}" class="flex items-center gap-3 border-t border-garis py-3 first:border-0 first:pt-0 last:pb-0">
            <span class="grid size-9 flex-none place-items-center rounded-full bg-biru-muda text-biru"><i class="bi bi-{{ $ikon }}"></i></span>
            <span class="min-w-0 flex-1 text-sm font-semibold">{{ $nama }}</span>
            <x-status :jenis="$jumlah > 0 ? 'menunggu' : 'selesai'">{{ $jumlah }}</x-status>
            <i class="bi bi-chevron-right text-abu"></i>
        </a>
    @endforeach
</x-kartu>

<x-kartu judul="Mahasiswa terbaru">
    @forelse ($mahasiswaBaru as $mhs)
        <div class="flex items-center gap-3 border-t border-garis py-2.5 first:border-0 first:pt-0 last:pb-0">
            <x-avatar :user="$mhs" ukuran="size-10" />
            <div class="min-w-0 flex-1">
                <strong class="block truncate text-sm">{{ $mhs->name }}</strong>
                <small class="block truncate text-abu">{{ $mhs->profil?->universitas ?? $mhs->email }}</small>
            </div>
        </div>
    @empty
        <p class="text-sm text-abu">Belum ada mahasiswa yang mendaftar.</p>
    @endforelse
</x-kartu>
@endsection