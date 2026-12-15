@extends('layouts.dasar')
@use('App\Models\Situs')

@section('isi')
@php
    $gambar = Situs::gambar('login_gambar');
    $logo = Situs::gambar('logo');
    $kiri = trim($__env->yieldContent('gambar_kiri')) !== '';
@endphp

<div id="auth" class="auth-root bg-biru-tua lg:bg-white" data-sisi="{{ $kiri ? 'kiri' : 'kanan' }}">
    <div id="auth-form" class="auth-form flex w-full flex-col lg:w-[48%] lg:justify-center lg:bg-white lg:px-16 lg:py-10">
        {{-- Kepala berwarna, hanya di HP --}}
        <a href="{{ route('beranda') }}" class="relative flex-none overflow-hidden px-6 pt-[calc(1.75rem+env(safe-area-inset-top))] pb-12 text-white lg:hidden">
            <span aria-hidden="true" class="absolute -top-10 -right-10 size-40 rounded-full bg-white/10"></span>
            <span aria-hidden="true" class="absolute top-16 right-12 size-10 rounded-full bg-white/10"></span>
            <span class="relative flex items-center gap-3">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" data-tanpa-skeleton class="size-11 rounded-xl bg-white object-contain p-1">
                @else
                    <span class="grid size-11 place-items-center rounded-xl bg-white text-xl text-biru"><i class="bi bi-mortarboard-fill"></i></span>
                @endif
                <span class="leading-tight">
                    <strong class="block tracking-widest">SIMMAGANG</strong>
                    <small class="text-sky-100">BPS Kota Kediri</small>
                </span>
            </span>
        </a>

        <div class="relative -mt-6 flex-1 rounded-t-3xl bg-white px-5 pt-6 pb-[calc(1.5rem+env(safe-area-inset-bottom))] lg:mt-0 lg:flex-none lg:rounded-none lg:p-0">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('beranda') }}" class="relative mb-10 hidden items-center gap-2 lg:inline-flex">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="" data-tanpa-skeleton class="size-8 rounded-lg object-contain">
                    @else
                        <span class="absolute -left-2 size-6 rotate-45 rounded-sm bg-[#8fdcf7]"></span>
                    @endif
                    <strong class="relative tracking-widest">SIMMAGANG</strong>
                </a>

                <div id="auth-isi">
                    @yield('form')
                </div>
            </div>
        </div>
    </div>

    <div id="auth-panel" class="auth-panel relative hidden flex-1 overflow-hidden bg-biru-muda lg:block">
        @if ($gambar)
            {{-- Foto tidak diberi class auth-gambar supaya tidak terbalik seperti cermin --}}
                        <img src="{{ $gambar }}" alt="" data-tanpa-skeleton class="auth-gambar absolute inset-0 size-full object-cover">
        @else
            <div class="auth-gambar absolute inset-0">
                <div class="absolute inset-x-[18%] top-[18%] bottom-0 rounded-t-full bg-[#bfe6f7]"></div>
                <span class="absolute top-[14%] right-[18%] size-16 rounded-2xl bg-[#29b9e7]"></span>
                <span class="absolute bottom-[12%] left-[14%] size-24 rounded-full bg-biru/30"></span>
            </div>

            <div class="absolute inset-0 grid place-content-center gap-4 px-16">
                <p class="mb-4 max-w-xs text-3xl font-semibold">Magang tercatat di satu tempat.</p>
                @foreach (['bi-send' => 'Pengajuan online', 'bi-geo-alt' => 'Presensi lokasi', 'bi-journal-text' => 'Logbook harian'] as $ikon => $nama)
                    <p class="{{ $loop->even ? 'ml-8' : '' }} flex items-center gap-3 rounded-2xl bg-white p-4 font-medium shadow-lg">
                        <span class="grid size-10 place-items-center rounded-full bg-biru text-white"><i class="bi {{ $ikon }}"></i></span>
                        {{ $nama }}
                    </p>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection