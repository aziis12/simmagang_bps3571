@extends('layouts.auth')

@section('judul', 'Daftar')

@section('form')
<h1 class="judul">Buat akun magang</h1>
<p class="mt-2 mb-6 text-abu">Cukup email dan password. Data diri diisi saat mengajukan magang.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('daftar') }}">
    @csrf
    <x-input label="Email" type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" autocomplete="username" required autofocus />
    <x-input label="Password (minimal 8 karakter)" type="password" name="password" placeholder="Masukkan password" minlength="8" autocomplete="new-password" required />
    <x-input label="Ulangi password" type="password" name="password_confirmation" placeholder="Ulangi password" minlength="8" autocomplete="new-password" required />
    <x-tombol class="w-full !rounded-full py-3">Daftar</x-tombol>
</form>

<p class="mt-4 text-center text-xs text-abu">
    Dengan mendaftar, kamu setuju dengan
    <a href="{{ route('syarat') }}" class="text-biru underline">syarat penggunaan</a> dan
    <a href="{{ route('privasi') }}" class="text-biru underline">kebijakan privasi</a>.
</p>
<p class="mt-4 text-center text-sm text-abu">Sudah punya akun? <a href="{{ route('login') }}" data-auth-link class="font-semibold text-biru">Masuk</a></p>
@endsection