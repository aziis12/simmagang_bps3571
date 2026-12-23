@extends('layouts.publik')
@use('App\Models\Situs')

@section('judul', 'Syarat Penggunaan')

@section('konten')
@php
    $bagian = [
        'Akun' => [
            'Satu akun dipakai oleh satu orang.',
            'Jaga kerahasiaan passwordmu dan jangan pinjamkan akun ke orang lain.',
        ],
        'Pengajuan magang' => [
            'Isi data dengan benar dan unggah berkas milikmu sendiri.',
            'Mengirim pengajuan belum berarti diterima. Keputusan ada pada BPS Kota Kediri.',
        ],
        'Presensi dan logbook' => [
            'Presensi dilakukan sendiri dari perangkat yang kamu pegang.',
            'Dilarang memalsukan lokasi GPS.',
            'Logbook diisi sesuai kegiatan yang benar benar dikerjakan.',
            'Presensi dengan lokasi atau catatan yang tidak lengkap akan ditandai di sistem.',
        ],
        'Perubahan' => [
            'Syarat ini bisa diperbarui mengikuti aturan magang di BPS Kota Kediri.',
        ],
    ];
@endphp

<h1 class="judul">Syarat Penggunaan</h1>
<p class="mt-2 text-sm text-abu">Terakhir diperbarui 13 Desember 2026</p>
<p class="mt-6">Dengan memakai SIMMAGANG, kamu setuju dengan ketentuan berikut.</p>

@foreach ($bagian as $judul => $daftar)
    <h2 class="mt-8 text-lg font-semibold">{{ $judul }}</h2>
    <ul class="mt-3 list-disc space-y-2 pl-5 text-abu">
        @foreach ($daftar as $isi)
            <li>{{ $isi }}</li>
        @endforeach
    </ul>
@endforeach

<h2 class="mt-8 text-lg font-semibold">Kontak</h2>
<p class="mt-3 text-abu">
    Pertanyaan bisa dikirim ke
    <a href="mailto:{{ Situs::ambil('email') }}" class="text-biru underline">{{ Situs::ambil('email') }}</a>.
</p>
@endsection