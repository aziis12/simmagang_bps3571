@extends('layouts.auth')

@section('judul', 'Lupa Password')

@section('form')
<h1 class="text-4xl font-extrabold text-biru-tua">Lupa Password</h1>
<p class="mt-2 mb-6 text-lg text-abu">Masukkan email akunmu. Kode OTP akan dikirim ke sana.</p>

@include('partials.pesan')

<form method="POST" action="{{ route('lupa.kirim') }}">
    @csrf
    <x-input label="Email" type="email" name="email" value="{{ old('email') }}" required autofocus />
    <x-tombol class="w-full !bg-biru-tua !border-biru-tua py-3 text-lg">Kirim Kode</x-tombol>
</form>

<p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-biru">Kembali ke halaman masuk</a></p>
@endsection