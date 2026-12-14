@extends('layouts.dasar')
@use('App\Models\Situs')
@include('partials.gaya-publik')

@section('isi')
@php
    $gambar = Situs::gambar('login_gambar');
    $logo = Situs::gambar('logo');
    $kiri = trim($__env->yieldContent('gambar_kiri')) !== '';
@endphp

<div id="auth" class="auth-root skl bg-white" data-sisi="{{ $kiri ? 'kiri' : 'kanan' }}">
    <div id="auth-form" class="auth-form flex w-full flex-col justify-center px-6 py-10 sm:px-12 lg:w-[48%] lg:px-16">
        <div class="mx-auto w-full max-w-md">
            <a href="{{ route('beranda') }}" class="relative mb-10 inline-flex items-center gap-2">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" class="size-8 rounded-lg object-contain">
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

    <div id="auth-panel" class="auth-panel relative hidden flex-1 overflow-hidden bg-biru-muda lg:block">
        @if ($gambar)
            {{-- Foto tidak diberi class auth-gambar supaya tidak terbalik seperti cermin --}}
            <img src="{{ $gambar }}" alt="" class="absolute inset-0 size-full object-cover">
        @else
            <div class="auth-gambar absolute inset-0">
                <div class="absolute inset-x-[18%] top-[18%] bottom-0 rounded-t-full bg-[#bfe6f7]"></div>
                <span class="melayang-lambat absolute top-[14%] right-[18%] size-16 rounded-2xl bg-[#29b9e7]"></span>
                <span class="melayang absolute bottom-[12%] left-[14%] size-24 rounded-full bg-biru/30"></span>
            </div>

            <div class="absolute inset-0 grid place-content-center gap-4 px-16">
                <p class="judul mb-4 max-w-xs">Magang tercatat di satu tempat.</p>
                @foreach (['bi-send' => 'Pengajuan online', 'bi-geo-alt' => 'Presensi lokasi', 'bi-journal-text' => 'Logbook harian'] as $ikon => $nama)
                    <p class="{{ $loop->even ? 'melayang-lambat ml-8' : 'melayang' }} flex items-center gap-3 rounded-2xl bg-white p-4 font-medium shadow-lg">
                        <span class="grid size-10 place-items-center rounded-full bg-biru text-white"><i class="bi {{ $ikon }}"></i></span>
                        {{ $nama }}
                    </p>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection