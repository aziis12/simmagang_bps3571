@extends('layouts.auth')

@section('judul', 'Daftar')

@section('form')
<h1 class="text-4xl font-extrabold text-biru-tua">Buat Akun</h1>
<p class="mt-2 mb-6 text-lg text-abu">Cukup email dan password. Data dirimu diisi saat mengajukan magang.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('daftar') }}">
    @csrf
    <x-input label="Email" type="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" required autofocus />
    <x-input label="Password (minimal 8 karakter)" type="password" name="password" placeholder="Masukkan password" minlength="8" required />
    <x-input label="Ulangi Password" type="password" name="password_confirmation" placeholder="Ulangi password" minlength="8" required />
    <x-tombol class="w-full !bg-biru-tua !border-biru-tua py-3 text-lg">Daftar</x-tombol>
</form>

<p class="mt-5 text-center text-sm text-abu">Sudah punya akun? <a href="{{ route('login') }}" data-auth-link class="font-semibold text-biru">Masuk</a></p>
@endsection