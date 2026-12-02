@extends('layouts.mahasiswa')

@section('judul', 'Profil')
@section('subjudul', 'Data diri dan password')

@section('konten')
<div class="kartu">
    <form method="POST" action="{{ route('mahasiswa.profil.update') }}">
        @csrf
        @method('PUT')
        <div class="dua-kolom">
            <label>Nama Lengkap
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </label>
            <label>Email
                <input type="email" value="{{ $user->email }}" disabled>
            </label>
            <label>NIM
                <input type="text" name="nim" value="{{ old('nim', $profil?->nim) }}" required>
            </label>
            <label>Nomor HP
                <input type="tel" name="no_hp" value="{{ old('no_hp', $profil?->no_hp) }}" required>
            </label>
            <label>Universitas
                <input type="text" name="universitas" value="{{ old('universitas', $profil?->universitas) }}" required>
            </label>
            <label>Jurusan
                <input type="text" name="jurusan" value="{{ old('jurusan', $profil?->jurusan) }}" required>
            </label>
            <label>Semester
                <input type="number" name="semester" value="{{ old('semester', $profil?->semester) }}" min="1" max="14">
            </label>
            <label>Alamat
                <input type="text" name="alamat" value="{{ old('alamat', $profil?->alamat) }}">
            </label>
        </div>
        <button type="submit" class="tombol">Simpan</button>
    </form>
</div>

<div class="kartu">
    <h3>Ganti Password</h3>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <label>Password Lama
            <input type="password" name="password_lama" required>
        </label>
        <div class="dua-kolom">
            <label>Password Baru (minimal 8 karakter)
                <input type="password" name="password" minlength="8" required>
            </label>
            <label>Ulangi Password Baru
                <input type="password" name="password_confirmation" minlength="8" required>
            </label>
        </div>
        <button type="submit" class="tombol">Ganti Password</button>
    </form>
</div>
@endsection