@extends('layouts.dasar')

@section('isi')
@php($magang = auth()->user()->magangAktif())
@php($dimulai = auth()->user()->magangDimulai())
@php($diterima = auth()->user()->pengajuan()->where('status', 'diterima')->exists())
<div data-notif="{{ route('notifikasi.hitung') }}"
    data-pengguna="{{ auth()->id() }}">
    <aside class="fixed inset-y-0 left-0 w-60 border-r border-garis bg-white px-4 py-5 max-md:hidden">
        @include('partials.logo')

        <nav class="mt-8 flex flex-col gap-1.5">
            <x-menu ke="mahasiswa.dashboard" ikon="house-door">Beranda</x-menu>
            <x-menu ke="mahasiswa.pengajuan.index" aktif="mahasiswa.pengajuan.*" ikon="file-earmark-text" kunci="pengajuan">Pengajuan</x-menu>
            @if ($magang)
                <x-menu ke="mahasiswa.absensi" ikon="geo-alt">Presensi</x-menu>
            @endif
            @if ($dimulai)
                <x-menu ke="mahasiswa.logbook" ikon="journal-text">Logbook</x-menu>
            @endif
            @if ($diterima)
                <x-menu ke="mahasiswa.penilaian" ikon="star">Penilaian Logbook</x-menu>
                <x-menu ke="mahasiswa.penilaian-akhir" ikon="award">Penilaian akhir</x-menu>
                <x-menu ke="mahasiswa.sertifikat" aktif="mahasiswa.sertifikat*" ikon="award">Sertifikat</x-menu>
            @endif
            <x-menu ke="mahasiswa.profil" ikon="person">Profil</x-menu>
        </nav>
    </aside>

    <main class="min-h-dvh md:ml-60">
        <header class="sticky top-0 z-20 flex flex-wrap items-center gap-x-3 border-b border-garis bg-white/90 px-4 pt-[env(safe-area-inset-top)] backdrop-blur-md md:px-8">
            <div class="min-w-0 flex-1 py-2.5">
                <h1 class="truncate text-lg leading-tight font-bold md:text-2xl">@yield('judul')</h1>
                <p class="truncate text-xs text-abu md:text-sm">@yield('subjudul')</p>
            </div>
            @include('partials.lonceng')
            @include('partials.akun')
            <div class="basis-full">@include('partials.pesan-masuk')</div>
        </header>

        <div class="px-4 pt-4 pb-28 md:px-8 md:pt-6 md:pb-10">
            @include('partials.pesan')
            @yield('konten')
        </div>
    </main>

    <nav aria-label="Menu utama" class="fixed inset-x-0 bottom-0 z-20 flex border-t border-garis bg-white px-1 pb-[env(safe-area-inset-bottom)] md:hidden">
        <x-menu-bawah ke="mahasiswa.dashboard" ikon="house-door">Beranda</x-menu-bawah>
        <x-menu-bawah ke="mahasiswa.pengajuan.index" aktif="mahasiswa.pengajuan.*" ikon="file-earmark-text" kunci="pengajuan">Pengajuan</x-menu-bawah>
        @if ($magang)
            <x-menu-bawah ke="mahasiswa.absensi" ikon="geo-alt">Presensi</x-menu-bawah>
        @endif
        @if ($dimulai)
            <x-menu-bawah ke="mahasiswa.logbook" ikon="journal-text">Logbook</x-menu-bawah>
        @endif
        @if ($diterima)
            <x-menu-bawah ke="mahasiswa.penilaian" ikon="star">Penilaian Logbook</x-menu-bawah>
            <x-menu-bawah ke="mahasiswa.sertifikat" aktif="mahasiswa.sertifikat*" ikon="award">Sertifikat</x-menu-bawah>
        @else
            <x-menu-bawah ke="mahasiswa.profil" ikon="person">Profil</x-menu-bawah>
        @endif
    </nav>
</div>
@endsection