@extends('layouts.auth')

@section('judul', 'Masuk')
@section('gambar_kiri', '1')

@section('form')
<h1 class="judul">Masuk ke akun</h1>
<p class="mt-2 mb-6 text-abu">Cek status pengajuan, isi presensi, dan tulis logbook.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('login') }}">
    @csrf
    <x-input label="Email" type="email" name="email" placeholder="Masukkan email" value="{{ old('email', request()->cookie('email_ingat')) }}" autocomplete="username" required />
    <x-input label="Password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required />
    <label class="mb-5 flex items-center gap-2 text-sm">
        <input type="checkbox" name="ingat" value="1" class="size-4 accent-biru" @checked(old('ingat', request()->cookie('email_ingat')))> Ingat saya
    </label>
    <x-tombol class="w-full !rounded-full py-3">Masuk</x-tombol>
</form>

<p class="mt-5 text-center text-sm text-abu">Belum punya akun? <a href="{{ route('daftar') }}" data-auth-link class="font-semibold text-biru">Daftar</a></p>
@endsection