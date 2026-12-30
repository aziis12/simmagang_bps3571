@extends('layouts.dasar')

@section('isi')
@php($lainnya = request()->routeIs('admin.tampilan*', 'admin.penilaian', 'admin.sertifikat', 'admin.kuesioner', 'admin.pegawai', 'admin.pengaturan', 'password'))
@php($item = 'flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-3 text-[15px] font-semibold text-teks hover:bg-biru-muda hover:text-biru')
<div data-notif="{{ route('notifikasi.hitung') }}"
    data-pengguna="{{ auth()->id() }}">
    <aside class="fixed inset-y-0 left-0 w-60 overflow-y-auto border-r border-garis bg-white px-4 py-5 max-md:hidden">
        @include('partials.logo')

        <nav class="mt-8 flex flex-col gap-1.5">
            <x-menu ke="admin.dashboard" ikon="grid">Dashboard</x-menu>
            <x-menu ke="admin.pengajuan.index" aktif="admin.pengajuan.*" ikon="inbox" kunci="pengajuan">Pengajuan</x-menu>
            <x-menu ke="admin.arsip.index" aktif="admin.arsip.*" ikon="archive">Arsip</x-menu>
            <x-menu ke="admin.absensi" aktif="admin.absensi*" ikon="geo-alt">Presensi</x-menu>
            <x-menu ke="admin.logbook" aktif="admin.logbook*" ikon="journal-text" kunci="logbook">Logbook</x-menu>
            <x-menu ke="admin.penilaian" ikon="star">Penilaian</x-menu>
            <x-menu ke="admin.sertifikat" ikon="award" kunci="sertifikat">Sertifikat</x-menu>
            <x-menu ke="admin.kuesioner" ikon="ui-checks">Kuesioner</x-menu>
            <x-menu ke="admin.pegawai" ikon="people">Pegawai</x-menu>
            <x-menu ke="admin.tampilan" aktif="admin.tampilan*" ikon="palette">Tampilan Situs</x-menu>
            <x-menu ke="admin.kalender" ikon="calendar3">Kalender</x-menu>
            <x-menu ke="admin.pengaturan" ikon="gear">Pengaturan</x-menu>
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

            @if (request()->routeIs('admin.dashboard') && Hash::check('admin12345', auth()->user()->password))
                <div class="mb-3 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-900">
                    Password admin masih bawaan. <a href="{{ route('password') }}" class="font-semibold text-biru">Ganti sekarang</a>
                </div>
            @endif

            @if (request()->routeIs('admin.dashboard') && $badge['sertifikat'])
                <a href="{{ route('admin.sertifikat') }}" class="mb-3 flex items-center gap-3 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-900">
                    <i class="bi bi-award-fill text-lg"></i>
                    <span><strong>{{ $badge['sertifikat'] }} peserta</strong> perlu dibuatkan sertifikat. Lihat daftarnya</span>
                </a>
            @endif

            @yield('konten')
        </div>
    </main>

    <nav aria-label="Menu utama" class="md:hidden">
        <input type="checkbox" id="buka-lainnya" class="peer" hidden>
        <label for="buka-lainnya" class="invisible fixed inset-0 z-30 bg-slate-900/45 opacity-0 transition-opacity duration-300 peer-checked:visible peer-checked:opacity-100"></label>

        <div class="invisible fixed inset-x-0 bottom-0 z-40 max-h-[80dvh] translate-y-full overflow-y-auto rounded-t-3xl bg-white px-3 pt-3 pb-[calc(1rem+env(safe-area-inset-bottom))] transition-[transform,visibility] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] peer-checked:visible peer-checked:translate-y-0">
            <div class="mx-auto mb-3 h-1 w-10 rounded-full bg-garis"></div>
            <a href="{{ route('admin.arsip.index') }}" class="{{ $item }}"><i class="bi bi-archive text-lg"></i> Arsip</a>
            <a href="{{ route('admin.penilaian') }}" class="{{ $item }}"><i class="bi bi-star text-lg"></i> Penilaian</a>
            <a href="{{ route('admin.sertifikat') }}" class="{{ $item }}"><i class="bi bi-award text-lg"></i> Sertifikat</a>
            <a href="{{ route('admin.kuesioner') }}" class="{{ $item }}"><i class="bi bi-ui-checks text-lg"></i> Kuesioner</a>
            <a href="{{ route('admin.pegawai') }}" class="{{ $item }}"><i class="bi bi-people text-lg"></i> Pegawai</a>
            <a href="{{ route('admin.tampilan') }}" class="{{ $item }}"><i class="bi bi-palette text-lg"></i> Tampilan Situs</a>
            <a href="{{ route('admin.kalender') }}" class="{{ $item }}"><i class="bi bi-calendar3 text-lg"></i> Kalender</a>
            <a href="{{ route('admin.pengaturan') }}" class="{{ $item }}"><i class="bi bi-gear text-lg"></i> Pengaturan</a>
            <a href="{{ route('password') }}" class="{{ $item }}"><i class="bi bi-key text-lg"></i> Ganti Password</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="{{ $item }} !text-red-700"><i class="bi bi-box-arrow-left text-lg"></i> Keluar</button>
            </form>
        </div>

        <div class="fixed inset-x-0 bottom-0 z-50 flex border-t border-garis bg-white px-1 pb-[env(safe-area-inset-bottom)]">
            <x-menu-bawah ke="admin.dashboard" ikon="grid">Dashboard</x-menu-bawah>
            <x-menu-bawah ke="admin.pengajuan.index" aktif="admin.pengajuan.*" ikon="inbox" kunci="pengajuan">Pengajuan</x-menu-bawah>
            <x-menu-bawah ke="admin.absensi" aktif="admin.absensi*" ikon="geo-alt">Presensi</x-menu-bawah>
            <x-menu-bawah ke="admin.logbook" aktif="admin.logbook*" ikon="journal-text" kunci="logbook">Logbook</x-menu-bawah>
            <label for="buka-lainnya" @class([
                'flex min-w-0 flex-1 cursor-pointer flex-col items-center gap-0.5 pt-1.5 pb-1 text-[11px] font-semibold',
                'text-biru' => $lainnya,
                'text-abu' => ! $lainnya,
            ])>
                <span @class(['grid h-8 w-14 place-items-center rounded-full text-xl', 'bg-biru-muda' => $lainnya])><i class="bi bi-three-dots"></i></span>
                <span>Lainnya</span>
            </label>
        </div>
    </nav>
</div>
@endsection