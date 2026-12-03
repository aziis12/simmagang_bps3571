@extends('layouts.dasar')

@section('judul', 'Daftar')

@section('isi')
<div class="grid min-h-screen place-items-center bg-linear-to-br from-biru-muda to-latar px-4 py-6">
    <div class="w-full max-w-2xl rounded-3xl border border-garis bg-white p-7 shadow-xl">
        @include('partials.logo')
        <h1 class="mt-6 text-2xl font-bold">Daftar Akun</h1>
        <p class="mb-5 text-abu">Isi data dirimu dengan benar.</p>

        @include('partials.pesan')

        <form method="POST" action="{{ route('daftar') }}">
            @csrf
            <div class="grid gap-x-4 md:grid-cols-2">
                <x-input label="Nama Lengkap" type="text" name="name" value="{{ old('name') }}" required />
                <x-input label="Email" type="email" name="email" value="{{ old('email') }}" required />
                <x-input label="NIM" type="text" name="nim" value="{{ old('nim') }}" required />
                <x-input label="Nomor HP" type="tel" name="no_hp" value="{{ old('no_hp') }}" required />
                <x-input label="Universitas" type="text" name="universitas" value="{{ old('universitas') }}" required />
                <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan') }}" required />
                <x-input label="Semester (boleh kosong)" type="number" name="semester" value="{{ old('semester') }}" min="1" max="14" />
            </div>
            <div class="grid gap-x-4 md:grid-cols-2">
                <x-input label="Password (minimal 8 karakter)" type="password" name="password" required />
                <x-input label="Ulangi Password" type="password" name="password_confirmation" required />
            </div>
            <x-tombol class="w-full">Daftar</x-tombol>
        </form>

        <p class="mt-4 text-center text-sm text-abu">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-biru">Masuk</a></p>
    </div>
</div>
@endsection