@extends('layouts.dasar')

@section('isi')
@php($dipilih = session('pembimbing_id'))
<div>
    <aside class="fixed inset-y-0 left-0 w-60 border-r border-garis bg-white px-4 py-5 max-md:hidden">
        @include('partials.logo')

        <nav class="mt-8 flex flex-col gap-1.5">
            <x-menu ke="pembimbing.dashboard" ikon="house-door">Beranda</x-menu>
            @if ($dipilih)
                <x-menu ke="pembimbing.peserta.daftar" aktif="pembimbing.peserta*" ikon="people">Peserta</x-menu>
                <x-menu ke="pembimbing.penilaian" aktif="pembimbing.penilaian*" ikon="star">Penilaian Logbook</x-menu>
                <x-menu ke="pembimbing.nilai-akhir" aktif="pembimbing.nilai-akhir*" ikon="award">Nilai akhir</x-menu>
            @endif
        </nav>
    </aside>

    <main class="min-h-dvh md:ml-60">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-garis bg-white/90 px-4 pt-[env(safe-area-inset-top)] backdrop-blur-md md:px-8">
            <div class="min-w-0 flex-1 py-2.5">
                <h1 class="truncate text-lg leading-tight font-bold md:text-2xl">@yield('judul')</h1>
                <p class="truncate text-xs text-abu md:text-sm">@yield('subjudul')</p>
            </div>
            @include('partials.akun')
        </header>

        <div class="px-4 pt-4 pb-28 md:px-8 md:pt-6 md:pb-10">
            @include('partials.pesan')
            @yield('konten')
        </div>
    </main>

    <nav aria-label="Menu utama" class="fixed inset-x-0 bottom-0 z-20 flex border-t border-garis bg-white px-1 pb-[env(safe-area-inset-bottom)] md:hidden">
        <x-menu-bawah ke="pembimbing.dashboard" ikon="house-door">Beranda</x-menu-bawah>
        @if ($dipilih)
            <x-menu-bawah ke="pembimbing.peserta.daftar" aktif="pembimbing.peserta*" ikon="people">Peserta</x-menu-bawah>
            <x-menu-bawah ke="pembimbing.penilaian" aktif="pembimbing.penilaian*" ikon="star">Penilaian Logbook</x-menu-bawah>
            <x-menu-bawah ke="pembimbing.nilai-akhir" aktif="pembimbing.nilai-akhir*" ikon="award">Nilai akhir</x-menu-bawah>
        @endif
    </nav>
</div>
@endsection