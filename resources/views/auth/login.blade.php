@extends('layouts.dasar')

@section('judul', 'Masuk')

@section('isi')
<div class="grid min-h-screen place-items-center bg-linear-to-br from-biru-muda to-latar px-4 py-6">
    <div class="w-full max-w-md rounded-3xl border border-garis bg-white p-7 shadow-xl">
        @include('partials.logo')
        <h1 class="mt-6 text-2xl font-bold">Masuk</h1>
        <p class="mb-5 text-abu">Silakan masuk ke akunmu.</p>

        @include('partials.pesan')

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <x-input label="Email" type="email" name="email" value="{{ old('email') }}" required autofocus />
            <x-input label="Password" type="password" name="password" required />
            <label class="mb-3.5 flex items-center gap-2 text-sm">
                <input type="checkbox" name="ingat" class="m-0 w-auto"> Ingat saya
            </label>
            <x-tombol class="w-full">Masuk</x-tombol>
        </form>

        <p class="mt-4 text-center text-sm text-abu">Belum punya akun? <a href="{{ route('daftar') }}" class="font-semibold text-biru">Daftar</a></p>
    </div>
</div>
@endsection