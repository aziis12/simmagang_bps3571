@extends('layouts.dasar')
@use('App\Models\Situs')

@section('judul', 'Beranda')

@section('isi')
@php
    $hero = Situs::gambar('hero_gambar');
    $tentang = Situs::gambar('tentang_gambar');
    $logo = Situs::gambar('logo');
    $penuh = ! \App\Models\KebutuhanMagang::masihButuh(today());
    $sisa = null;

    $jam = fn ($nilai) => str_replace(':', '.', substr($nilai, 0, 5));
    $batasMasuk = $jam($periode?->batas_masuk ?? '08:35');
    $bukaLogbook = $jam($periode?->buka_logbook ?? '16:00');

    $alamat = Situs::ambil('alamat');
    $telepon = Situs::ambil('telepon');
    $surel = Situs::ambil('email');
    $web = Situs::ambil('website');
    $webUrl = $web ? (str_starts_with($web, 'http') ? $web : 'https://'.$web) : null;
    $peta = 'https://www.google.com/maps?q='.config('magang.latitude').','.config('magang.longitude');

    $ajakanUrl = auth()->check() ? route('dashboard') : route('daftar');
    $ajakanTeks = auth()->check() ? 'Buka dashboard' : 'Daftar akun magang';

    $menu = [
        'layanan' => 'Layanan',
        'cara' => 'Cara daftar',
        'syarat' => 'Persyaratan',
        'kontak' => 'Kontak',
    ];

    $layanan = [
        ['ph-paper-plane-tilt', 'bg-biru', 'Pengajuan online', 'Isi data diri, pilih tanggal magang, lalu unggah surat pengajuan dan CV. Statusnya bisa kamu pantau sendiri.'],
        ['ph-map-pin', 'bg-[#1493c4]', 'Presensi lokasi', 'Presensi masuk dan pulang lewat HP. Lokasimu tercatat sebagai pengganti tanda tangan di kertas.'],
        ['ph-notebook', 'bg-biru-tua', 'Logbook harian', 'Tulis kegiatanmu setiap hari kerja. Admin meninjau dan menyetujuinya langsung di web.'],
    ];

    $langkah = [
        ['Buat akun', 'Cukup dengan nama, email, dan kata sandi.'],
        ['Kirim pengajuan', 'Lengkapi formulir dan unggah berkas dalam bentuk PDF.'],
        ['Mulai magang', 'Setelah diterima, menu presensi dan logbook aktif sesuai tanggal magangmu.'],
    ];

    $berkas = [
        ['ph-envelope-simple', 'Surat pengajuan', 'Surat pengantar magang dari kampus.', 'Wajib'],
        ['ph-identification-card', 'CV', 'Daftar riwayat hidup terbaru.', 'Wajib'],
        ['ph-file-text', 'Proposal magang', 'Lampirkan kalau kampusmu memintanya.', 'Opsional'],
        ['ph-kanban', 'Rencana mini projek', 'Cukup ditulis di formulir.', 'Opsional'],
    ];

    $tagline = [
        'Magang tanpa berkas tercecer.',
        'Dari pengajuan sampai logbook,',
        'tercatat di satu tempat.',
    ];
@endphp

@include('partials.beranda.gaya')

<div class="skl overflow-x-clip bg-white text-teks">
    <a href="#konten" class="button-sm sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-60 focus:rounded-lg focus:bg-white focus:p-3">Langsung ke isi</a>

    @include('partials.beranda.navbar')

    <div id="konten" role="main">
        @include('partials.beranda.hero')
        @include('partials.beranda.fitur')
        @include('partials.beranda.info')
    </div>

    @include('partials.beranda.footer')
</div>

@include('partials.beranda.skrip')
@endsection