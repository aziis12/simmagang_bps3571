@extends('layouts.dasar')

@section('judul', 'Daftar')

@section('isi')
<div class="halaman-form">
    <div class="kotak-form lebar">
        @include('partials.logo')
        <h1>Daftar Akun</h1>
        <p>Isi data dirimu dengan benar.</p>

        @include('partials.pesan')

        <form method="POST" action="{{ route('daftar') }}">
            @csrf
            <div class="dua-kolom">
                <label>Nama Lengkap
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </label>
                <label>NIM
                    <input type="text" name="nim" value="{{ old('nim') }}" required>
                </label>
                <label>Nomor HP
                    <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required>
                </label>
                <label>Universitas
                    <input type="text" name="universitas" value="{{ old('universitas') }}" required>
                </label>
                <label>Jurusan
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}" required>
                </label>
                <label>Semester (boleh kosong)
                    <input type="number" name="semester" value="{{ old('semester') }}" min="1" max="14">
                </label>
            </div>
            <div class="dua-kolom">
                <label>Password (minimal 8 karakter)
                    <input type="password" name="password" required>
                </label>
                <label>Ulangi Password
                    <input type="password" name="password_confirmation" required>
                </label>
            </div>
            <button type="submit" class="tombol penuh">Daftar</button>
        </form>

        <p class="tengah">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection