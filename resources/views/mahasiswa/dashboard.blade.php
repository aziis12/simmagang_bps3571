@extends('layouts.mahasiswa')

@section('judul', 'Beranda')
@section('subjudul', 'Halo, '.$user->name)

@section('konten')
<div class="sorot">
    <small>Status Pengajuan</small>
    <h2>{{ $pengajuan ? ucfirst($pengajuan->labelStatus()) : 'Belum ada pengajuan' }}</h2>

    @if ($user->magangAktif())
        <a href="{{ route('mahasiswa.absensi') }}" class="tombol putih">Absen Hari Ini</a>
    @elseif ($user->bisaMengajukan())
        <a href="{{ route('mahasiswa.pengajuan.create') }}" class="tombol putih">Ajukan Magang</a>
    @else
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="tombol putih">Lihat Detail</a>
    @endif
</div>

@if ($perbaikan)
    <div class="catatan">
        {{ $perbaikan }} logbook perlu diperbaiki.
        <a href="{{ route('mahasiswa.logbook') }}">Buka Logbook</a>
    </div>
@endif

<div class="kartu">
    <h3>Alur Magang</h3>
    <ol class="alur">
        <li class="selesai"><strong>Daftar akun</strong><span>Akunmu sudah aktif.</span></li>
        <li class="{{ $pengajuan ? 'selesai' : '' }}"><strong>Kirim pengajuan</strong><span>Tanggal magang, surat, dan CV.</span></li>
        <li class="{{ $pengajuan?->status === 'diterima' ? 'selesai' : '' }}"><strong>Verifikasi admin</strong><span>Diterima, revisi, atau ditolak.</span></li>
        <li class="{{ $pengajuan?->labelStatus() === 'selesai' ? 'selesai' : '' }}"><strong>Magang</strong><span>Absen dan isi logbook setiap hari kerja.</span></li>
    </ol>
</div>
@endsection