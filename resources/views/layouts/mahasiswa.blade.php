@extends('layouts.dasar')

@section('isi')
@php($magang = auth()->user()->magangAktif())
@php($dimulai = auth()->user()->magangDimulai())
<div class="panel panel-mahasiswa"
    data-notif="{{ route('notifikasi.hitung') }}"
    data-push-kunci="{{ config('push.public') }}"
    data-push-simpan="{{ route('push.simpan') }}">
    <aside class="sidebar">
        @include('partials.logo')

        <nav class="menu">
            <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'aktif' : '' }}">
                <i class="bi bi-house-door"></i> Beranda
            </a>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->routeIs('mahasiswa.pengajuan.*') ? 'aktif' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Pengajuan
                @include('partials.angka', ['kunci' => 'pengajuan'])
            </a>
            @if ($magang)
                <a href="{{ route('mahasiswa.absensi') }}" class="{{ request()->routeIs('mahasiswa.absensi') ? 'aktif' : '' }}">
                    <i class="bi bi-geo-alt"></i> Absen
                </a>
            @endif
            @if ($dimulai)
                <a href="{{ route('mahasiswa.logbook') }}" class="{{ request()->routeIs('mahasiswa.logbook') ? 'aktif' : '' }}">
                    <i class="bi bi-journal-text"></i> Logbook
                    @include('partials.angka', ['kunci' => 'logbook'])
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
            @include('partials.lonceng')
            @include('partials.akun')
        </header>

        @include('partials.pesan')
        @include('partials.push')
        @yield('konten')
    </main>

    <nav class="nav-bawah">
        <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'aktif' : '' }}">
            <i class="bi bi-house-door"></i><span>Beranda</span>
        </a>
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->routeIs('mahasiswa.pengajuan.*') ? 'aktif' : '' }}">
            <i class="bi bi-file-earmark-text"></i><span>Pengajuan</span>
            @include('partials.angka', ['kunci' => 'pengajuan'])
        </a>
        @if ($magang)
            <a href="{{ route('mahasiswa.absensi') }}" class="{{ request()->routeIs('mahasiswa.absensi') ? 'aktif' : '' }}">
                <i class="bi bi-geo-alt"></i><span>Absen</span>
            </a>
        @endif
        @if ($dimulai)
            <a href="{{ route('mahasiswa.logbook') }}" class="{{ request()->routeIs('mahasiswa.logbook') ? 'aktif' : '' }}">
                <i class="bi bi-journal-text"></i><span>Logbook</span>
                @include('partials.angka', ['kunci' => 'logbook'])
            </a>
        @endif
    </nav>
</div>
<script src="{{ asset('js/notif.js') }}"></script>
<script src="{{ asset('js/push.js') }}"></script>
@endsection