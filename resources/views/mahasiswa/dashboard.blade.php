@extends('layouts.dasar')

@section('judul', 'Daftar')

@section('isi')
<div class="grid min-h-screen place-items-center bg-linear-to-br from-biru-muda to-latar px-4 py-6">
    <div class="w-full max-w-md rounded-3xl border border-garis bg-white p-7 shadow-xl">
        @include('partials.logo')
        <h1 class="mt-6 text-2xl font-bold">Daftar Akun</h1>
        <p class="mb-5 text-abu">Cukup email dan password. Data dirimu diisi saat mengajukan magang.</p>

        @include('partials.pesan')

        <form method="POST" action="{{ route('daftar') }}">
            @csrf
            <x-input label="Email" type="email" name="email" value="{{ old('email') }}" required autofocus />
            <x-input label="Password (minimal 8 karakter)" type="password" name="password" minlength="8" required />
            <x-input label="Ulangi Password" type="password" name="password_confirmation" minlength="8" required />
            <x-tombol class="w-full">Daftar</x-tombol>
        </form>

        <p class="mt-4 text-center text-sm text-abu">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-biru">Masuk</a></p>
    </div>
</div>
@endsection