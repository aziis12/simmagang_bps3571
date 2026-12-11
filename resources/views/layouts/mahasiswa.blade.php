@extends('layouts.dasar')

@section('isi')
@php($magang = auth()->user()->magangAktif())
@php($dimulai = auth()->user()->magangDimulai())
<div data-notif="{{ route('notifikasi.hitung') }}"
    data-pengguna="{{ auth()->id() }}"
    data-push-kunci="{{ config('push.public') }}"
    data-push-simpan="{{ route('push.simpan') }}"
    data-push-sw="{{ asset('sw.js') }}">
    @include('partials.ornamen', ['ikon' => 'mortarboard'])
    <aside class="fixed inset-y-0 left-0 w-64 border-r border-garis bg-white px-4 py-5 max-md:hidden">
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
        </nav>
    </aside>

    <main class="max-w-7xl p-8 md:ml-64 max-md:px-4 max-md:pt-5 max-md:pb-28">
        <header class="mb-6 flex items-center gap-3.5">
            <div class="flex-1">
                <h1 class="text-2xl font-bold leading-snug">@yield('judul')</h1>
                <p class="text-abu">@yield('subjudul')</p>
            </div>
            @include('partials.lonceng')
            @include('partials.akun')
        </header>

        @include('partials.pesan')
        @yield('konten')
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-10 flex rounded-t-3xl border-t border-garis bg-white px-2 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] shadow-lg md:hidden">
        <x-menu-bawah ke="mahasiswa.dashboard" ikon="house-door">Beranda</x-menu-bawah>
        <x-menu-bawah ke="mahasiswa.pengajuan.index" aktif="mahasiswa.pengajuan.*" ikon="file-earmark-text" kunci="pengajuan">Pengajuan</x-menu-bawah>
        @if ($magang)
            <x-menu-bawah ke="mahasiswa.absensi" ikon="geo-alt">Presensi</x-menu-bawah>
        @endif
        @if ($dimulai)
            <x-menu-bawah ke="mahasiswa.logbook" ikon="journal-text">Logbook</x-menu-bawah>
        @endif
    </nav>
</div>
@endsection