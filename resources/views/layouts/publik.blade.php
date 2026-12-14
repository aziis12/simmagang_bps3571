@extends('layouts.dasar')
@include('partials.gaya-publik')

@section('isi')
<div class="skl flex min-h-screen flex-col bg-white text-teks">
    <header class="flex justify-center px-4 pt-3">
        <div class="flex w-full max-w-3xl items-center justify-between gap-4 rounded-full border border-garis py-2 pr-2 pl-6 shadow-sm">
            <a href="{{ route('beranda') }}" class="font-semibold tracking-widest">SIMMAGANG</a>
            <a href="{{ route('beranda') }}" class="btn">Ke beranda</a>
        </div>
    </header>

    <div class="mx-auto w-full max-w-3xl flex-1 px-6 py-16">
        @yield('konten')
    </div>

    <footer class="bg-biru-tua px-6 py-8 text-center text-sm text-white">
        <div class="flex flex-wrap justify-center gap-6 font-medium">
            <a href="{{ route('privasi') }}" class="hover:underline">Kebijakan privasi</a>
            <a href="{{ route('syarat') }}" class="hover:underline">Syarat penggunaan</a>
        </div>
        <p class="mt-4">&copy; {{ date('Y') }} BPS Kota Kediri</p>
    </footer>
</div>
@endsection