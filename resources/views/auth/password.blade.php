@extends('layouts.'.auth()->user()->role)

@section('judul', 'Akun Saya')
@section('subjudul', auth()->user()->email)

@section('konten')
<div class="rounded-2xl border border-garis bg-white p-6 shadow-sm">
    <h3 class="mb-3 text-lg font-bold">Ganti Password</h3>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <x-input label="Password Lama" type="password" name="password_lama" required />
        <x-input label="Password Baru (minimal 8 karakter)" type="password" name="password" minlength="8" required />
        <x-input label="Ulangi Password Baru" type="password" name="password_confirmation" minlength="8" required />
        <x-tombol>Simpan</x-tombol>
    </form>
</div>
@endsection