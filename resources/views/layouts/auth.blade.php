@extends('layouts.dasar')
@use('App\Models\Situs')

@section('isi')
@php
    $gambar = Situs::gambar('login_gambar');
    $logo = Situs::gambar('logo');
    $kiri = trim($__env->yieldContent('gambar_kiri')) !== '';
@endphp

<div id="auth" class="auth-root bg-linear-to-br from-white via-latar to-biru-muda/60" data-sisi="{{ $kiri ? 'kiri' : 'kanan' }}">
    <div id="auth-form" class="auth-form flex w-full flex-col justify-center px-6 py-10 sm:px-12 lg:w-[48%] lg:px-16">
        <div class="mx-auto w-full max-w-md">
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

            <div id="auth-isi">
                @yield('form')
            </div>
        </div>
    </div>

    <div id="auth-panel" class="auth-panel relative hidden flex-1 overflow-hidden bg-linear-to-br from-biru-tua via-biru to-sky-600 lg:block">
        <div class="auth-gambar absolute inset-0">
            @if ($gambar)
                <img src="{{ $gambar }}" alt="" class="size-full object-cover">
            @else
                <div class="absolute -top-24 -right-24 size-96 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-32 left-10 size-96 rounded-full bg-white/10"></div>
            @endif
        </div>

        @unless ($gambar)
            <div class="absolute inset-0 grid place-items-center p-16 text-center text-white">
                <div class="max-w-sm">
                    <i class="bi bi-mortarboard-fill text-8xl"></i>
                    <h2 class="mt-4 text-3xl font-bold leading-tight">Kelola magang jadi lebih mudah</h2>
                    <p class="mt-3 text-lg text-sky-100">Pengajuan, presensi, dan logbook dalam satu tempat.</p>
                </div>
            </div>
        @endunless
    </div>
</div>
@endsection