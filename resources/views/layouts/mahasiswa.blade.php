@extends('layouts.dasar')

@section('isi')
@php($magang = auth()->user()->magangAktif())
@php($dimulai = auth()->user()->magangDimulai())
<div class="panel panel-mahasiswa">
    <aside class="sidebar">
        @include('partials.logo')

        <nav class="menu">
            <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'aktif' : '' }}">
                <i class="bi bi-house-door"></i> Beranda
            </a>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->routeIs('mahasiswa.pengajuan.*') ? 'aktif' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Pengajuan
            </a>
            @if ($magang)
                <a href="{{ route('mahasiswa.absensi') }}" class="{{ request()->routeIs('mahasiswa.absensi') ? 'aktif' : '' }}">
                    <i class="bi bi-geo-alt"></i> Absen
                </a>
            @endif
            @if ($dimulai)
                <a href="{{ route('mahasiswa.logbook') }}" class="{{ request()->routeIs('mahasiswa.logbook') ? 'aktif' : '' }}">
                    <i class="bi bi-journal-text"></i> Logbook
                </a>
            @endif
        </nav>
    </aside>

    <main class="konten">
        <header class="kepala">
            <div>
                <h1>@yield('judul')</h1>
                <p>@yield('subjudul')</p>
            </div>
            @include('partials.akun')
        </header>

        @include('partials.pesan')
        @yield('konten')
    </main>

    <nav class="nav-bawah">
        <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'aktif' : '' }}">
            <i class="bi bi-house-door"></i><span>Beranda</span>
        </a>
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->routeIs('mahasiswa.pengajuan.*') ? 'aktif' : '' }}">
            <i class="bi bi-file-earmark-text"></i><span>Pengajuan</span>
        </a>
        @if ($magang)
            <a href="{{ route('mahasiswa.absensi') }}" class="{{ request()->routeIs('mahasiswa.absensi') ? 'aktif' : '' }}">
                <i class="bi bi-geo-alt"></i><span>Absen</span>
            </a>
        @endif
        @if ($dimulai)
            <a href="{{ route('mahasiswa.logbook') }}" class="{{ request()->routeIs('mahasiswa.logbook') ? 'aktif' : '' }}">
                <i class="bi bi-journal-text"></i><span>Logbook</span>
            </a>
        @endif
    </nav>
</div>
@endsection