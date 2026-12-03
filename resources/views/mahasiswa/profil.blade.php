@extends('layouts.mahasiswa')

@section('judul', 'Profil')
@section('subjudul', 'Data diri dan password')

@section('konten')
<x-kartu>
    <form method="POST" action="{{ route('mahasiswa.profil.update') }}">
        @csrf
        @method('PUT')
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Nama Lengkap" type="text" name="name" value="{{ old('name', $user->name) }}" required />
            <x-input label="Email" type="email" value="{{ $user->email }}" class="text-abu disabled:bg-latar" disabled />
            <x-input label="NIM" type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required />
            <x-input label="Nomor HP" type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" required />
            <x-input label="Universitas" type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required />
            <x-input label="Jurusan" type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required />
            <x-input label="Semester" type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14" />
            <x-input label="Alamat" type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}" />
        </div>
        <x-tombol>Simpan</x-tombol>
    </form>
</x-kartu>

<x-kartu judul="Ganti Password">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <x-input label="Password Lama" type="password" name="password_lama" required />
        <div class="grid gap-x-4 md:grid-cols-2">
            <x-input label="Password Baru (minimal 8 karakter)" type="password" name="password" minlength="8" required />
            <x-input label="Ulangi Password Baru" type="password" name="password_confirmation" minlength="8" required />
        </div>
        <x-tombol>Ganti Password</x-tombol>
    </form>
</x-kartu>
@endsection