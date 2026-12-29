@extends('layouts.mahasiswa')
@use('App\Models\Situs')

@section('judul', 'Beranda')
@section('subjudul', today()->translatedFormat('l, d F Y'))

@section('konten')
@php
    $pengumuman = Situs::ambil('pengumuman');

    $jam = now()->hour;
    $salam = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $kalimat = match ($tahap) {
        'belum' => 'Kamu belum mengajukan magang. Mulai dengan mengisi pengajuan.',
        'diproses' => 'Pengajuanmu sedang diperiksa admin. Kamu akan dapat notifikasi begitu ada keputusan.',
        'booking' => 'Kamu lolos seleksi. Segera unggah surat pengantar di halaman Pengajuan.',
        'cek_berkas' => 'Berkasmu sedang diperiksa admin.',
        'hangus' => 'Batas unggah berkas sudah lewat. Hubungi admin lewat chat atau ajukan lagi.',
        'ditolak' => 'Pengajuan sebelumnya belum bisa diterima. Kamu bisa mengajukan lagi.',
        'menunggu' => $hariKeMulai > 1 ? 'Pengajuanmu diterima. Magang dimulai '.$hariKeMulai.' hari lagi.' : 'Pengajuanmu diterima. Magang dimulai besok.',
        'aktif' => 'Semangat magang hari ini.',
        'selesai' => 'Masa magangmu sudah selesai. Terima kasih sudah magang di BPS Kota Kediri.',
    };
@endphp

<section class="mb-3 rounded-2xl bg-biru-tua p-4 text-white md:p-6">
    <div class="flex items-center gap-3.5">
        <x-avatar :user="$user" ukuran="size-14" class="ring-2 ring-white/40" />

        <div class="min-w-0 flex-1">
            <small class="text-sky-100">{{ $salam }}</small>
            <h2 class="text-lg leading-tight font-bold wrap-anywhere md:text-2xl">{{ $user->name }}</h2>
        </div>

        @if ($pengajuan)
            <x-status :jenis="$pengajuan->labelStatus()" class="self-start" />
        @endif
    </div>

    <p class="mt-3 text-sm text-sky-100">{{ $kalimat }}</p>
</section>

@if (in_array($pengajuan?->status, ['booking', 'diterima']))
    <x-banner-lolos :pengajuan="$pengajuan" :tombol="true" />
@endif

@if ($pengumuman)
    <div class="mb-3 flex gap-3 rounded-2xl border border-biru bg-biru-muda p-3.5 text-sm text-biru-tua">
        <i class="bi bi-megaphone-fill text-lg"></i>
        <div class="min-w-0">
            <strong class="block">Pengumuman</strong>
            <p class="whitespace-pre-line wrap-anywhere">{{ $pengumuman }}</p>
        </div>
    </div>
@endif

@if ($pengingat)
    <div class="mb-3 flex gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-3.5 text-sm text-amber-900">
        <i class="bi bi-bell-fill text-lg"></i>
        <div class="min-w-0">
            <strong class="block">Pengingat hari ini</strong>
            @foreach ($pengingat as $teks)
                <p>{{ $teks }}</p>
            @endforeach
        </div>
    </div>
@endif

@if (! $user->foto)
    <x-catatan>
        Kamu belum punya foto profil.
        <a href="{{ route('mahasiswa.profil') }}" class="font-semibold text-biru">Unggah foto 3x4 atau 4x6</a>
    </x-catatan>
@endif

@if ($progres && $tahap === 'aktif')
    <x-kartu>
        <div class="flex items-end justify-between">
            <div>
                <small class="text-abu">Progres magang</small>
                <strong class="block text-3xl leading-none text-biru-tua">{{ $progres['persen'] }}%</strong>
            </div>
            <small class="text-abu">Hari ke-{{ $progres['lewat'] }} dari {{ $progres['total'] }}</small>
        </div>
        <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-biru-muda">
            <div class="h-full rounded-full bg-biru" style="width: {{ $progres['persen'] }}%"></div>
        </div>
        <p class="mt-2 text-xs text-abu">
            Sisa {{ $progres['sisa'] }} hari, selesai {{ $dimulai->tanggal_selesai->translatedFormat('d F Y') }}.
        </p>
    </x-kartu>
@endif

@if ($dimulai && in_array($tahap, ['aktif', 'selesai']))
    <x-kartu judul="Ringkasan kehadiran">
        <div class="grid grid-cols-4 gap-2">
            <x-statistik gaya="ubin" warna="hijau" label="Hadir" :angka="$ringkasan['hadir']" />
            <x-statistik gaya="ubin" warna="kuning" label="Telat" :angka="$ringkasan['terlambat']" />
            <x-statistik gaya="ubin" warna="biru" label="Izin" :angka="$ringkasan['izin']" />
            <x-statistik gaya="ubin" warna="merah" label="Alpa" :angka="$ringkasan['alpa']" />
        </div>
    </x-kartu>
@endif

<x-kartu judul="Status pengajuan">
    @if ($pengajuan)
        <div class="flex flex-wrap items-center justify-between gap-2">
            <strong>{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }} sampai {{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</strong>
            <x-status :jenis="$pengajuan->labelStatus()" />
        </div>

        <div class="mt-1 text-sm text-abu">
            @if ($pengajuan->nama_pembimbing)
                <p>Pembimbing: {{ $pengajuan->nama_pembimbing }}</p>
            @endif
        </div>

        @if ($pengajuan->catatan_admin && in_array($pengajuan->status, ['booking', 'diterima', 'ditolak']))
            <x-catatan :merah="$pengajuan->status === 'ditolak'">
                <strong>Catatan admin:</strong> {{ $pengajuan->catatan_admin }}
            </x-catatan>
        @endif

        <div class="mt-3 flex flex-wrap gap-2">
            <x-tombol gaya="garis" kecil :href="route('mahasiswa.pengajuan.index')">Lihat pengajuan</x-tombol>

            @if ($pengajuan->status === 'diterima' && $pengajuan->file_loa)
                <x-tombol kecil :href="route('mahasiswa.pengajuan.loa', $pengajuan)" target="_blank"><i class="bi bi-download"></i> Surat LOA</x-tombol>
            @endif

            @if ($user->bisaMengajukan())
                <x-tombol kecil :href="route('mahasiswa.pengajuan.create')"><i class="bi bi-plus-lg"></i> Ajukan lagi</x-tombol>
            @endif
        </div>
    @else
        <p class="text-sm text-abu">Siapkan CV dalam bentuk PDF, lalu isi formulir pengajuan.</p>
        <x-tombol class="mt-3 w-full" :href="route('mahasiswa.pengajuan.create')">
            <i class="bi bi-plus-lg"></i> Ajukan magang
        </x-tombol>
    @endif
</x-kartu>
@endsection