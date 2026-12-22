@extends('layouts.auth')

@section('judul', 'Kode OTP')

@section('form')
<h1 class="text-4xl font-extrabold text-biru-tua">Cek Email</h1>
<p class="mt-2 mb-6 text-lg text-abu">Kalau {{ $email }} terdaftar, kode 6 angka sudah dikirim. Cek juga folder spam.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('lupa.reset') }}">
    @csrf
    <x-input label="Kode OTP" type="text" name="otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required autofocus />
    <x-input label="Password Baru (minimal 8 karakter)" type="password" name="password" minlength="8" required />
    <x-input label="Ulangi Password Baru" type="password" name="password_confirmation" minlength="8" required />
    <x-tombol class="w-full !bg-biru-tua !border-biru-tua py-3 text-lg">Ganti Password</x-tombol>
</form>

<p class="mt-5 text-center text-sm"><a href="{{ route('lupa') }}" class="font-semibold text-biru">Kirim ulang kode</a></p>
@endsection