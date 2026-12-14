@php
    $ikonSitus = \App\Models\Situs::gambar('logo') ?? asset('favicon.svg');
    $ringkas = 'Pengajuan magang, presensi, dan logbook harian di BPS Kota Kediri dalam satu website.';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a6c9f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul') - SIMMAGANG BPS Kota Kediri</title>
    <meta name="description" content="{{ $ringkas }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SIMMAGANG BPS Kota Kediri">
    <meta property="og:description" content="{{ $ringkas }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og.png') }}">
    <link rel="icon" href="{{ $ikonSitus }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('gaya')
</head>
<body class="bg-latar font-sans leading-relaxed text-teks">
    @yield('isi')
</body>
</html>