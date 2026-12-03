@extends('layouts.mahasiswa')

@section('judul', 'Beranda')
@section('subjudul', 'Halo, '.$user->name)

@section('konten')
@if ($perbaikan)
    <x-catatan>
        Ada <strong>{{ $perbaikan }} logbook</strong> yang perlu diperbaiki.
        <a href="{{ route('mahasiswa.logbook') }}" class="font-semibold text-biru">Lihat logbook</a>
    </x-catatan>
@endif

<x-kartu judul="Status Pengajuan">
    @if ($pengajuan)
        <x-status :jenis="$pengajuan->labelStatus()" class="mb-2" />
        <h3 class="mb-1 text-lg font-bold">
            {{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}
        </h3>

        @if ($pengajuan->nama_pembimbing)
            <p class="text-abu">Pembimbing: {{ $pengajuan->nama_pembimbing }}</p>
        @endif

        @if ($pengajuan->selesai())
            <p class="mt-3 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                <i class="bi bi-check-circle-fill"></i>
                Masa magangmu sudah selesai pada {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}. Terima kasih sudah magang di BPS Kota Kediri.
            </p>
        @endif

        @if ($pengajuan->catatan_admin && in_array($pengajuan->status, ['diterima', 'ditolak']))
            <x-catatan :merah="$pengajuan->status === 'ditolak'">
                <strong>Catatan admin:</strong> {{ $pengajuan->catatan_admin }}
            </x-catatan>
        @endif

        <div class="mt-4 flex flex-wrap gap-2">
            <x-tombol gaya="garis" :href="route('mahasiswa.pengajuan.index')">Lihat Pengajuan</x-tombol>

            @if ($user->bisaMengajukan())
                <x-tombol :href="route('mahasiswa.pengajuan.create')"><i class="bi bi-plus-lg"></i> Ajukan Lagi</x-tombol>
            @endif
        </div>
    @else
        <p class="text-abu">Kamu belum mengajukan magang.</p>
        <x-tombol class="mt-3" :href="route('mahasiswa.pengajuan.create')">
            <i class="bi bi-plus-lg"></i> Ajukan Magang
        </x-tombol>
    @endif
</x-kartu>

@if ($user->magangAktif())
    <x-kartu judul="Hari Ini">
        <div class="mt-3 flex flex-wrap gap-2">
            <x-tombol :href="route('mahasiswa.absensi')"><i class="bi bi-geo-alt-fill"></i> Presensi</x-tombol>
            <x-tombol gaya="garis" :href="route('mahasiswa.logbook')"><i class="bi bi-journal-text"></i> Logbook</x-tombol>
        </div>
    </x-kartu>
@endif
@endsection