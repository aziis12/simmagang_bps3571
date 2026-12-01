@extends('layouts.'.auth()->user()->role)

@section('judul', 'Ganti Password')
@section('subjudul', auth()->user()->email)

@section('konten')
<div class="kartu">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <label>Password Lama
            <input type="password" name="password_lama" required>
        </label>
        <label>Password Baru (minimal 8 karakter)
            <input type="password" name="password" minlength="8" required>
        </label>
        <label>Ulangi Password Baru
            <input type="password" name="password_confirmation" minlength="8" required>
        </label>
        <button type="submit" class="tombol">Simpan</button>
    </form>
</div>
@endsection