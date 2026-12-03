@extends('layouts.mahasiswa')

@section('judul', 'Beranda')
@section('subjudul', 'Halo, '.$user->name)

@section('konten')
<div class="mb-5 rounded-2xl bg-linear-to-br from-biru-tua to-biru p-6 text-white">
    <small class="text-sky-100">Status Pengajuan</small>
    <h2 class="mb-3 text-2xl font-bold">{{ $pengajuan ? ucfirst($pengajuan->labelStatus()) : 'Belum ada pengajuan' }}</h2>

    @if ($user->magangAktif())
        <x-tombol gaya="putih" :href="route('mahasiswa.absensi')">Absen Hari Ini</x-tombol>
    @elseif ($user->bisaMengajukan())
        <x-tombol gaya="putih" :href="route('mahasiswa.pengajuan.create')">Ajukan Magang</x-tombol>
    @else
        <x-tombol gaya="putih" :href="route('mahasiswa.pengajuan.index')">Lihat Detail</x-tombol>
    @endif
</div>

@if ($perbaikan)
    <x-catatan class="mt-0 mb-5">
        {{ $perbaikan }} logbook perlu diperbaiki.
        <a href="{{ route('mahasiswa.logbook') }}" class="font-semibold text-biru">Buka Logbook</a>
    </x-catatan>
@endif

@php
    $alur = [
        ['Daftar akun', 'Akunmu sudah aktif.', true],
        ['Kirim pengajuan', 'Tanggal magang, surat, dan CV.', (bool) $pengajuan],
        ['Verifikasi admin', 'Diterima, revisi, atau ditolak.', $pengajuan?->status === 'diterima'],
        ['Magang', 'Absen dan isi logbook setiap hari kerja.', $pengajuan?->labelStatus() === 'selesai'],
    ];
@endphp

<x-kartu judul="Alur Magang">
    <ol class="mt-4">
        @foreach ($alur as [$judul, $isi, $selesai])
            <li class="relative pb-5 pl-9 last:pb-0">
                @if (! $loop->last)
                    <span class="absolute top-5 bottom-0 left-2 w-0.5 bg-garis"></span>
                @endif
                <span @class([
                    'absolute top-1 left-0 size-[18px] rounded-full border-3',
                    'border-biru bg-biru' => $selesai,
                    'border-garis bg-white' => ! $selesai,
                ])></span>
                <strong class="block">{{ $judul }}</strong>
                <span class="text-sm text-abu">{{ $isi }}</span>
            </li>
        @endforeach
    </ol>
</x-kartu>
@endsection