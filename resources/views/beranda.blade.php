@extends('layouts.dasar')

@section('judul', 'Beranda')

@section('isi')
@php
    $kartu = 'max-w-xs flex-1 basis-44 rounded-2xl border border-garis bg-white p-5 shadow-sm';
    $ikon = 'mb-3 grid size-11 place-items-center rounded-xl bg-biru-muda text-xl text-biru';
@endphp

<header class="sticky top-0 z-10 border-b border-garis bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-5 py-3">
        @include('partials.logo')
        <div class="flex gap-2">
            @auth
                <x-tombol kecil :href="route('dashboard')">Dashboard</x-tombol>
            @else
                <x-tombol kecil gaya="garis" :href="route('login')">Masuk</x-tombol>
                <x-tombol kecil :href="route('daftar')">Daftar</x-tombol>
            @endauth
        </div>
    </div>
</header>

<section class="bg-linear-to-br from-biru-tua via-biru to-sky-600 py-14 text-white md:py-20">
    <div class="mx-auto max-w-6xl px-5">
        <h1 class="max-w-2xl text-3xl font-bold leading-tight md:text-[40px]">Ajukan magang di BPS Kota Kediri secara online</h1>
        <p class="my-4 max-w-lg text-lg text-sky-100">Daftar, kirim berkas, dan pantau status pengajuanmu dalam satu website.</p>
        <div class="flex flex-wrap gap-3">
            <x-tombol gaya="putih" :href="route('daftar')">Daftar Sekarang</x-tombol>
            <x-tombol gaya="garis-putih" href="#langkah">Lihat Langkahnya</x-tombol>
        </div>
    </div>
</section>

<section class="py-14" id="langkah">
    <div class="mx-auto max-w-6xl px-5">
        <h2 class="mb-7 text-center text-2xl font-bold">Langkah Pengajuan</h2>
        <div class="flex flex-wrap justify-center gap-4">
                @foreach ([
                ['bi-person-plus', 'Daftar Akun', 'Buat akun cukup dengan email dan password.'],
                ['bi-file-earmark-arrow-up', 'Kirim Pengajuan', 'Isi data diri, pilih tanggal magang, lalu unggah surat pengajuan dan CV. Proposal dan rencana mini projek boleh dilampirkan.'],
                ['bi-hourglass-split', 'Tunggu Verifikasi', 'Admin akan menerima atau menolak pengajuanmu.'],
                ['bi-briefcase', 'Mulai Magang', 'Jika diterima, menu presensi dan logbook aktif saat magang dimulai.'],
                ['bi-journal-check', 'Presensi dan Logbook', 'Isi setiap hari kerja, Senin sampai Jumat.'],
            ] as [$bi, $judul, $isi])
                <div class="{{ $kartu }}">
                    <div class="{{ $ikon }}"><i class="bi {{ $bi }}"></i></div>
                    <small class="text-xs font-bold text-biru">Langkah {{ $loop->iteration }}</small>
                    <h3 class="mb-1 text-lg font-bold">{{ $judul }}</h3>
                    <p class="text-abu">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-biru-muda py-14">
    <div class="mx-auto max-w-6xl px-5">
        <h2 class="mb-7 text-center text-2xl font-bold">Berkas yang Disiapkan</h2>
        <div class="flex flex-wrap justify-center gap-4">
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-envelope-paper"></i></div>
                <h3 class="mb-1 text-lg font-bold">Surat Pengajuan</h3>
                <p class="text-abu">Surat pengantar magang dari kampus dalam bentuk PDF.</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-person-vcard"></i></div>
                <h3 class="mb-1 text-lg font-bold">CV</h3>
                <p class="text-abu">Daftar riwayat hidup terbaru dalam bentuk PDF.</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-file-earmark-text"></i></div>
                <h3 class="mb-1 text-lg font-bold">Proposal (opsional)</h3>
                <p class="text-abu">Proposal magang dalam bentuk PDF, boleh dikosongkan.</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-kanban"></i></div>
                <h3 class="mb-1 text-lg font-bold">Rencana Mini Projek (opsional)</h3>
                <p class="text-abu">Rencana projek selama magang dalam bentuk PDF, boleh dikosongkan.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-14" id="kontak">
    <div class="mx-auto max-w-6xl px-5">
        <h2 class="mb-7 text-center text-2xl font-bold">Hubungi Kami</h2>
        <div class="flex flex-wrap justify-center gap-4">
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-geo-alt"></i></div>
                <h3 class="mb-1 text-lg font-bold">Alamat</h3>
                <p class="text-abu">Jl. Penanggungan No. 14-G, Kota Kediri, Jawa Timur</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-telephone"></i></div>
                <h3 class="mb-1 text-lg font-bold">Telepon</h3>
                <p class="text-abu">(0354) 773238</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-envelope"></i></div>
                <h3 class="mb-1 text-lg font-bold">Email</h3>
                <p class="text-abu">bps3571@bps.go.id</p>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-globe"></i></div>
                <h3 class="mb-1 text-lg font-bold">Website</h3>
                <p class="text-abu"><a href="https://kedirikota.bps.go.id" target="_blank" class="font-semibold text-biru">kedirikota.bps.go.id</a></p>
            </div>
        </div>
    </div>
</section>

<footer class="bg-biru-tua p-5 text-center text-sm text-sky-100">
    &copy; {{ date('Y') }} SIMMAGANG BPS Kota Kediri
</footer>
@endsection