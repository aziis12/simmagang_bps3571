@extends('layouts.dasar')

@section('judul', 'Masuk')

@section('isi')
<div class="halaman-form">
    <div class="kotak-form">
        @include('partials.logo')
        <h1>Masuk</h1>
        <p>Silakan masuk ke akunmu.</p>

        @include('partials.pesan')

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label class="centang">
                <input type="checkbox" name="ingat"> Ingat saya
            </label>
            <button type="submit" class="tombol penuh">Masuk</button>
        </form>

        <p class="tengah">Belum punya akun? <a href="{{ route('daftar') }}">Daftar</a></p>
    </div>
</div>
@endsection