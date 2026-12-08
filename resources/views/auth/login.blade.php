@extends('layouts.auth')

@section('judul', 'Masuk')
@section('gambar_kiri', '1')

@section('form')
<h1 class="text-4xl font-extrabold text-biru-tua">Selamat Datang!</h1>
<p class="mt-2 mb-6 text-lg text-abu">Silakan masuk untuk mengakses sistem manajemen magang BPS Kota Kediri.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('login') }}">
    @csrf
    <x-input label="Email" type="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email', request()->cookie('email_ingat')) }}" autocomplete="username" required />
    <x-input label="Password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required />
    <label class="mb-5 flex items-center gap-2 text-sm">
        <input type="checkbox" name="ingat" value="1" class="size-4" @checked(old('ingat', request()->cookie('email_ingat'))) > Ingat saya
    </label>
    <x-tombol class="w-full !bg-biru-tua !border-biru-tua py-3 text-lg"><i class="bi bi-box-arrow-in-right"></i> Masuk</x-tombol>
</form>

<p class="mt-5 text-center text-sm text-abu">Belum punya akun? <a href="{{ route('daftar') }}" data-auth-link class="font-semibold text-biru">Daftar</a></p>
@endsection