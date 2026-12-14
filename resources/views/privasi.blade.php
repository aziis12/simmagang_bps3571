@extends('layouts.publik')
@use('App\Models\Situs')

@section('judul', 'Kebijakan Privasi')

@section('konten')
@php
    $bagian = [
        'Data yang kami simpan' => [
            'Akun: email dan password. Password disimpan dalam bentuk acak sehingga tidak bisa dibaca.',
            'Data diri: nama, NIM, nomor HP, universitas, jurusan, semester, alamat, dan foto profil.',
            'Berkas pengajuan: surat pengajuan, CV, proposal, dan rencana mini projek.',
            'Presensi: jam, titik lokasi, jarak dari kantor, akurasi GPS, alamat IP, serta keterangan dan bukti sakit atau izin.',
            'Logbook kegiatan harian.',
        ],
        'Kapan lokasi diambil' => [
            'Lokasi hanya diambil saat kamu menekan tombol presensi.',
            'Website tidak melacak posisimu di luar waktu itu.',
        ],
        'Untuk apa data dipakai' => [
            'Memproses pengajuan magang.',
            'Mencatat kehadiran dan kegiatan selama magang.',
            'Mengirim kabar tentang pengajuan dan kegiatan magangmu.',
        ],
        'Siapa yang bisa melihat' => [
            'Kamu bisa melihat datamu sendiri lewat akunmu.',
            'Admin BPS Kota Kediri bisa melihat data peserta untuk mengelola magang.',
        ],
        'Cookie' => [
            'Website memakai cookie agar kamu tetap masuk ke akun.',
            'Kalau kamu mencentang Ingat saya, emailmu diingat di perangkat itu selama 30 hari.',
        ],
    ];
@endphp

<h1 class="judul">Kebijakan Privasi</h1>
<p class="mt-2 text-sm text-abu">Terakhir diperbarui 13 Desember 2026</p>
<p class="mt-6">Halaman ini menjelaskan data apa yang disimpan SIMMAGANG dan untuk apa data tersebut dipakai.</p>

@foreach ($bagian as $judul => $daftar)
    <h2 class="mt-8 text-lg font-semibold">{{ $judul }}</h2>
    <ul class="mt-3 list-disc space-y-2 pl-5 text-abu">
        @foreach ($daftar as $isi)
            <li>{{ $isi }}</li>
        @endforeach
    </ul>
@endforeach

<h2 class="mt-8 text-lg font-semibold">Pertanyaan tentang datamu</h2>
<p class="mt-3 text-abu">
    Untuk memperbaiki atau meminta penghapusan data, hubungi BPS Kota Kediri lewat
    <a href="mailto:{{ Situs::ambil('email') }}" class="text-biru underline">{{ Situs::ambil('email') }}</a>.
</p>
@endsection