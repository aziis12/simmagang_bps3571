@extends('layouts.dasar')

@section('isi')
<main class="min-h-dvh">
    <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-garis bg-white/90 px-4 pt-[env(safe-area-inset-top)] backdrop-blur-md md:px-8">
        <div class="min-w-0 flex-1 py-2.5">
            <h1 class="truncate text-lg leading-tight font-bold md:text-2xl">@yield('judul')</h1>
            <p class="truncate text-xs text-abu md:text-sm">@yield('subjudul')</p>
        </div>
        @include('partials.akun')
    </header>

    <div class="mx-auto max-w-3xl px-4 pt-4 pb-10 md:pt-6">
        @include('partials.pesan')
        @yield('konten')
    </div>
</main>
@endsection