@extends('layouts.publik')

@section('judul', 'Halaman tidak ditemukan')

@section('konten')
<div class="text-center">
    <p class="text-8xl font-bold text-biru">404</p>
    <h1 class="judul mt-4">Halaman tidak ditemukan</h1>
    <p class="mt-3 mb-8 text-abu">Alamatnya mungkin salah ketik, atau halamannya sudah dipindahkan.</p>
    <a href="{{ route('beranda') }}" class="btn">Kembali ke beranda</a>
</div>
@endsection