@extends('layouts.dasar')

@section('isi')
@php
    // [label, ikon, route, pola] atau [label, ikon, [[label, route, pola, badge], ...]]
    $menu = [
        ['Dashboard', 'grid', 'admin.dashboard', 'admin.dashboard'],
        ['Pengajuan', 'inbox', [
            ['Daftar pengajuan', 'admin.pengajuan.index', 'admin.pengajuan.*', 'pengajuan'],
            ['Arsip', 'admin.arsip.index', 'admin.arsip.*'],
        ]],
        ['Presensi', 'geo-alt', 'admin.absensi', 'admin.absensi*'],
        ['Logbook', 'journal-text', 'admin.logbook', 'admin.logbook*'],
        ['Penilaian Logbook', 'star', 'admin.penilaian', 'admin.penilaian'],
        ['Penilaian akhir', 'award', 'admin.penilaian-akhir', 'admin.penilaian-akhir*'],
        ['Sertifikat', 'award', [
            ['Sertifikat', 'admin.sertifikat', 'admin.sertifikat*', 'sertifikat'],
            ['Kuesioner', 'admin.kuesioner', 'admin.kuesioner*'],
        ]],
        ['Kalender', 'calendar3', 'admin.kalender', 'admin.kalender'],
        ['Pengaturan', 'gear', [
            ['Tampilan situs', 'admin.tampilan', 'admin.tampilan*'],
            ['Pegawai', 'admin.pegawai', 'admin.pegawai*'],
            ['Pengaturan sistem', 'admin.pengaturan', 'admin.pengaturan*'],
        ]],
    ];

    $dasar = 'flex w-full cursor-pointer items-center gap-3 rounded-xl px-3.5 py-2.5 text-[15px] font-semibold';
    $gaya = fn ($aktif) => $aktif ? 'bg-biru text-white' : 'text-abu hover:bg-biru-muda hover:text-biru';
@endphp

<div data-notif="{{ route('notifikasi.hitung') }}" data-pengguna="{{ auth()->id() }}">
    <aside class="fixed inset-y-0 left-0 w-60 overflow-y-auto border-r border-garis bg-white px-4 py-5 max-md:hidden">
        @include('partials.logo')

        <nav class="mt-8 flex flex-col gap-1">
            @foreach ($menu as $m)
                @if (is_array($m[2]))
                    <details @if (collect($m[2])->contains(fn ($s) => request()->routeIs($s[2]))) open @endif>
                        <summary class="{{ $dasar }} {{ $gaya(false) }} list-none [&::-webkit-details-marker]:hidden">
                            <i class="bi bi-{{ $m[1] }} text-lg"></i>
                            <span class="flex-1">{{ $m[0] }}</span>
                            <i class="bi bi-chevron-down text-xs"></i>
                        </summary>
                        <div class="ml-6 flex flex-col gap-1 border-l border-garis pl-2">
                            @foreach ($m[2] as $s)
                                <a href="{{ route($s[1]) }}" class="{{ $dasar }} {{ $gaya(request()->routeIs($s[2])) }}">
                                    {{ $s[0] }}
                                    @if (isset($s[3]))
                                        @include('partials.angka', ['kunci' => $s[3], 'posisi' => 'ml-auto'])
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a href="{{ route($m[2]) }}" class="{{ $dasar }} {{ $gaya(request()->routeIs($m[3])) }}">
                        <i class="bi bi-{{ $m[1] }} text-lg"></i> {{ $m[0] }}
                    </a>
                @endif
            @endforeach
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
                <div data-pengingat class="mb-3 flex items-center gap-3 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-900">
                    <span class="min-w-0 flex-1">Password admin masih bawaan. <a href="{{ route('password') }}" class="font-semibold text-biru">Ganti sekarang</a></span>
                    <button type="button" data-tutup-pengingat aria-label="Tutup pengingat password" class="grid size-8 flex-none place-items-center rounded-lg hover:bg-amber-200">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @if (request()->routeIs('admin.dashboard') && $badge['sertifikat'])
                <div data-pengingat class="mb-3 flex items-center gap-3 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-900">
                    <i class="bi bi-award-fill text-lg"></i>
                    <a href="{{ route('admin.sertifikat') }}" class="min-w-0 flex-1 hover:underline"><strong>{{ $badge['sertifikat'] }} peserta</strong> perlu dibuatkan sertifikat. Lihat daftarnya</a>
                    <button type="button" data-tutup-pengingat aria-label="Tutup pengingat sertifikat" class="grid size-8 flex-none place-items-center rounded-lg hover:bg-amber-200">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @yield('konten')
        </div>
    </main>

    <nav aria-label="Menu utama" class="md:hidden">
        <input type="checkbox" id="buka-lainnya" class="peer" hidden>
        <label for="buka-lainnya" class="invisible fixed inset-0 z-30 bg-slate-900/45 peer-checked:visible"></label>

        <div class="invisible fixed inset-x-0 bottom-0 z-40 max-h-[80dvh] translate-y-full overflow-y-auto rounded-t-3xl bg-white px-3 pt-3 pb-24 transition-[transform,visibility] peer-checked:visible peer-checked:translate-y-0">
            @foreach ($menu as $m)
                @if (is_array($m[2]))
                    <p class="px-3.5 pt-3 text-xs font-bold text-abu">{{ $m[0] }}</p>
                    @foreach ($m[2] as $s)
                        <a href="{{ route($s[1]) }}" class="{{ $dasar }} {{ $gaya(request()->routeIs($s[2])) }}">{{ $s[0] }}</a>
                    @endforeach
                @elseif (in_array($m[0], ['Penilaian Logbook', 'Penilaian akhir', 'Kalender']))
                    <a href="{{ route($m[2]) }}" class="{{ $dasar }} {{ $gaya(request()->routeIs($m[3])) }}">{{ $m[0] }}</a>
                @endif
            @endforeach
            <a href="{{ route('password') }}" class="{{ $dasar }} text-teks">Ganti password</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="{{ $dasar }} text-red-700">Keluar</button>
            </form>
        </div>

        <div class="fixed inset-x-0 bottom-0 z-50 flex border-t border-garis bg-white px-1 pb-[env(safe-area-inset-bottom)]">
            <x-menu-bawah ke="admin.dashboard" ikon="grid">Dashboard</x-menu-bawah>
            <x-menu-bawah ke="admin.pengajuan.index" aktif="admin.pengajuan.*" ikon="inbox" kunci="pengajuan">Pengajuan</x-menu-bawah>
            <x-menu-bawah ke="admin.absensi" aktif="admin.absensi*" ikon="geo-alt">Presensi</x-menu-bawah>
            <x-menu-bawah ke="admin.logbook" aktif="admin.logbook*" ikon="journal-text">Logbook</x-menu-bawah>
            <label for="buka-lainnya" class="flex flex-1 cursor-pointer flex-col items-center pt-2 text-[11px] font-semibold text-abu">
                <i class="bi bi-three-dots text-xl"></i> Lainnya
            </label>
        </div>
    </nav>
</div>
@endsection