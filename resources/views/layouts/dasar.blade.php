<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a6c9f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul') - SIMMAGANG BPS Kota Kediri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('gaya')
</head>
<body class="bg-latar font-sans leading-relaxed text-teks">
    @yield('isi')
</body>
</html>