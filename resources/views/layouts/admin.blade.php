@extends('layouts.dasar')

@section('isi')
<div class="panel panel-admin"
    data-notif="{{ route('notifikasi.hitung') }}"
    data-push-kunci="{{ config('push.public') }}"
    data-push-simpan="{{ route('push.simpan') }}">
    <input type="checkbox" id="buka-menu" hidden>

    <aside class="sidebar">
        @include('partials.logo')

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
            <a href="{{ route('admin.pengajuan.index') }}" class="{{ request()->routeIs('admin.pengajuan.*') ? 'aktif' : '' }}">
                <i class="bi bi-inbox"></i> Pengajuan
                @include('partials.angka', ['kunci' => 'pengajuan'])
            </a>
            <a href="{{ route('admin.absensi') }}" class="{{ request()->routeIs('admin.absensi') ? 'aktif' : '' }}">
                <i class="bi bi-geo-alt"></i> Absensi
            </a>
            <a href="{{ route('admin.logbook') }}" class="{{ request()->routeIs('admin.logbook') ? 'aktif' : '' }}">
                <i class="bi bi-journal-text"></i> Logbook
                @include('partials.angka', ['kunci' => 'logbook'])
            </a>
            <a href="{{ route('admin.tinjauan') }}" class="{{ request()->routeIs('admin.tinjauan') ? 'aktif' : '' }}">
                <i class="bi bi-flag"></i> Tinjauan
                @include('partials.angka', ['kunci' => 'tinjauan'])
            </a>
            <a href="{{ route('admin.bidang.index') }}" class="{{ request()->routeIs('admin.bidang.*') ? 'aktif' : '' }}">
                <i class="bi bi-diagram-3"></i> Bidang
            </a>
            <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan') ? 'aktif' : '' }}">
                <i class="bi bi-gear"></i> Pengaturan
            </a>
        </nav>
    </aside>

    <label for="buka-menu" class="tirai"></label>

    <main class="konten">
        <header class="kepala">
            <label for="buka-menu" class="tombol-menu"><i class="bi bi-list"></i></label>
            <div>
                <h1>@yield('judul')</h1>
                <p>@yield('subjudul')</p>
            </div>
            @include('partials.lonceng')
            @include('partials.akun')
        </header>

        @include('partials.pesan')
        @include('partials.push')

        @if (request()->routeIs('admin.dashboard') && Hash::check('admin12345', auth()->user()->password))
            <div class="catatan">
                Password admin masih bawaan. <a href="{{ route('password') }}">Ganti sekarang</a>
            </div>
        @endif

        @yield('konten')
    </main>
</div>
<script src="{{ asset('js/notif.js') }}"></script>
<script src="{{ asset('js/push.js') }}"></script>
@endsection