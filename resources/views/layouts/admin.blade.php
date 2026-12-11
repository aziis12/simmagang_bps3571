@extends('layouts.dasar')

@section('isi')
<div data-notif="{{ route('notifikasi.hitung') }}"
    data-pengguna="{{ auth()->id() }}"
    data-push-kunci="{{ config('push.public') }}"
    data-push-simpan="{{ route('push.simpan') }}"
    data-push-sw="{{ asset('sw.js') }}">
    @include('partials.ornamen', ['ikon' => 'graph-up-arrow'])
    <input type="checkbox" id="buka-menu" class="peer" hidden>
    <label for="buka-menu" class="fixed inset-0 z-10 hidden bg-slate-900/45 max-md:peer-checked:block"></label>

    <aside class="fixed inset-y-0 left-0 z-20 w-64 overflow-y-auto border-r border-garis bg-white px-4 py-5 transition-transform max-md:-translate-x-full max-md:peer-checked:translate-x-0">
        @include('partials.logo')

        <nav class="mt-8 flex flex-col gap-1.5">
            <x-menu ke="admin.dashboard" ikon="grid">Dashboard</x-menu>
            <x-menu ke="admin.pengajuan.index" aktif="admin.pengajuan.*" ikon="inbox" kunci="pengajuan">Pengajuan</x-menu>
            <x-menu ke="admin.absensi" aktif="admin.absensi*" ikon="geo-alt" kunci="tinjauan">Presensi</x-menu>
            <x-menu ke="admin.logbook" aktif="admin.logbook*" ikon="journal-text" kunci="logbook">Logbook</x-menu>
            <x-menu ke="admin.bidang.index" aktif="admin.bidang.*" ikon="diagram-3">Bidang</x-menu>
            <x-menu ke="admin.tampilan" aktif="admin.tampilan*" ikon="palette">Tampilan Situs</x-menu>
            <x-menu ke="admin.pengaturan" ikon="gear">Pengaturan</x-menu>
        </nav>
    </aside>

    <main class="max-w-7xl p-8 md:ml-64 max-md:px-4 max-md:py-5">
        <header class="mb-6 flex items-center gap-3.5">
            <label for="buka-menu" class="cursor-pointer text-3xl md:hidden"><i class="bi bi-list"></i></label>
            <div class="flex-1">
                <h1 class="text-2xl font-bold leading-snug">@yield('judul')</h1>
                <p class="text-abu">@yield('subjudul')</p>
            </div>
            @include('partials.lonceng')
            @include('partials.akun')
        </header>

        @include('partials.pesan')

        @if (request()->routeIs('admin.dashboard') && Hash::check('admin12345', auth()->user()->password))
            <div class="mb-5 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-900">
                Password admin masih bawaan. <a href="{{ route('password') }}" class="font-semibold text-biru">Ganti sekarang</a>
            </div>
        @endif

        @yield('konten')
    </main>
</div>
@endsection