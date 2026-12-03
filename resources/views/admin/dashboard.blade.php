@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan data magang')

@section('konten')
@php
    $statistik = [
        ['people', $jumlahMahasiswa, 'Mahasiswa terdaftar'],
        ['hourglass-split', $menunggu, 'Pengajuan menunggu'],
        ['briefcase', $aktif, 'Peserta magang aktif'],
    ];
@endphp

<div class="mb-5 grid gap-4 md:grid-cols-3">
    @foreach ($statistik as [$bi, $angka, $label])
        <div class="flex items-center gap-4 rounded-2xl border border-garis bg-white p-5 shadow-sm">
            <div class="grid size-12 flex-none place-items-center rounded-xl bg-biru-muda text-2xl text-biru">
                <i class="bi bi-{{ $bi }}"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold leading-tight">{{ $angka }}</h2>
                <p class="text-abu">{{ $label }}</p>
            </div>
        </div>
    @endforeach
</div>

<x-kartu judul="Absensi Hari Ini">
    @if ($hariKerja)
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa', 'belum'] as $status)
                <x-status :jenis="$status">{{ ucfirst($status) }}: {{ $hariIni->get($status, 0) }}</x-status>
            @endforeach
        </div>
        <a href="{{ route('admin.absensi') }}" class="mt-3 inline-block font-semibold text-biru">Lihat absensi</a>
    @else
        <p class="text-abu">Hari ini libur.</p>
    @endif
</x-kartu>

<x-kartu judul="Perlu Ditindaklanjuti">
    <div class="mt-3 flex flex-wrap gap-2">
        <x-tombol gaya="garis" :href="route('admin.pengajuan.index')">{{ $menunggu }} pengajuan</x-tombol>
        <x-tombol gaya="garis" :href="route('admin.logbook')">{{ $logbookMenunggu }} logbook</x-tombol>
        <x-tombol gaya="garis" :href="route('admin.tinjauan')">{{ $absenDitandai }} absen ditandai</x-tombol>
    </div>
</x-kartu>

<x-kartu judul="Mahasiswa Terbaru">
    <x-tabel>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Universitas</th>
                <th>Nomor HP</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswaBaru as $mhs)
                <tr>
                    <td>{{ $mhs->name }}</td>
                    <td>{{ $mhs->profil?->nim }}</td>
                    <td>{{ $mhs->profil?->universitas }}</td>
                    <td>{{ $mhs->profil?->no_hp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada mahasiswa yang mendaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabel>
</x-kartu>
@endsection