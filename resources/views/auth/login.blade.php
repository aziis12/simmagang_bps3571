@extends('layouts.auth')

@section('judul', 'Masuk')
@section('gambar_kiri', '1')

@section('form')
<h1 class="text-2xl font-bold">Masuk ke akun</h1>
<p class="mt-1 mb-5 text-abu">Cek status pengajuan, isi presensi, dan tulis logbook.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('login') }}">
    @csrf
    <x-input label="Email" type="email" name="email" placeholder="Masukkan email" value="{{ old('email', request()->cookie('email_ingat')) }}" autocomplete="username" required />
    <x-input label="Password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required />
        <p class="-mt-2 mb-3 text-right text-sm"><a href="{{ route('lupa') }}" class="font-semibold text-biru">Lupa password?</a></p>
    <label class="mb-5 flex min-h-8 items-center gap-2 text-sm">
        <input type="checkbox" name="ingat" value="1" class="size-5 accent-biru" @checked(old('ingat', request()->cookie('email_ingat')))> Ingat saya
    </label>
    <x-tombol class="w-full">Masuk</x-tombol>
</form>

<p class="mt-5 text-center text-sm text-abu">Belum punya akun? <a href="{{ route('daftar') }}" data-auth-link class="font-semibold text-biru">Daftar</a></p>
@endsection