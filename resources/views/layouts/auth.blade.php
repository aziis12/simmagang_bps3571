@extends('layouts.dasar')
@use('App\Models\Situs')

@section('isi')
@php
    $gambar = Situs::gambar('login_gambar');
    $logo = Situs::gambar('logo');
    $logoBps = Situs::gambar('logo_bps');
@endphp

<div class="flex min-h-screen bg-linear-to-br from-white via-latar to-biru-muda/60">
    <div class="flex w-full flex-col px-6 py-6 sm:px-12 lg:w-[48%] lg:px-16">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 text-biru-tua">
            @if ($logoBps)
                <img src="{{ $logoBps }}" alt="BPS" class="h-11 w-auto">
            @else
                <span class="grid size-11 place-items-center rounded-xl bg-biru-muda text-2xl text-biru">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </span>
            @endif
            <span class="text-sm font-extrabold italic leading-tight">BADAN PUSAT STATISTIK<br>KOTA KEDIRI</span>
        </a>

        <div class="mx-auto my-auto w-full max-w-md py-8">
            <div class="mb-8 flex items-center gap-4">
                @if ($logo)
                    <img src="{{ $logo }}" alt="Logo" class="size-14 flex-none object-contain">
                @else
                    <span class="grid size-14 flex-none place-items-center rounded-2xl bg-biru-tua text-3xl text-white">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                @endif
                <span class="h-12 w-px bg-slate-300"></span>
                <span class="leading-tight">
                    <strong class="block text-4xl font-extrabold tracking-tight text-biru-tua">SIM<span class="text-biru">MAGANG</span></strong>
                    <small class="block text-sm text-teks">Sistem Informasi Manajemen Magang</small>
                </span>
            </div>

            @yield('form')
        </div>
    </div>

    <div class="relative hidden flex-1 overflow-hidden bg-linear-to-br from-biru-tua via-biru to-sky-600 lg:block lg:rounded-l-[40%_50%]">
        @if ($gambar)
            <img src="{{ $gambar }}" alt="" class="absolute inset-0 size-full object-cover">
        @else
            <div class="absolute -top-24 -right-24 size-96 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 left-10 size-96 rounded-full bg-white/10"></div>
            <div class="absolute inset-0 grid place-items-center p-16 text-center text-white">
                <div class="max-w-sm">
                    <i class="bi bi-mortarboard-fill text-8xl"></i>
                    <h2 class="mt-4 text-3xl font-bold leading-tight">Kelola magang jadi lebih mudah</h2>
                    <p class="mt-3 text-lg text-sky-100">Pengajuan, presensi, dan logbook dalam satu tempat.</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection