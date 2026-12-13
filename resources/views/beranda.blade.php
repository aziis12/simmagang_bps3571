@extends('layouts.dasar')
@use('App\Models\Situs')

@section('judul', 'Beranda')

@section('isi')
@php
    $hero = Situs::gambar('hero_gambar');
    $tentang = Situs::gambar('tentang_gambar');
    $logo = Situs::gambar('logo');
    $penuh = $periode?->penuh() ?? false;
    $sisa = $periode?->sisaKuota();

    $jam = fn ($nilai) => str_replace(':', '.', substr($nilai, 0, 5));
    $batasMasuk = $jam($periode?->batas_masuk ?? '08:35');
    $bukaPulang = $jam($periode?->buka_pulang ?? '16:00');
    $bukaLogbook = $jam($periode?->buka_logbook ?? '16:00');

    $alamat = Situs::ambil('alamat');
    $telepon = Situs::ambil('telepon');
    $surel = Situs::ambil('email');
    $web = Situs::ambil('website');
    $webUrl = $web ? (str_starts_with($web, 'http') ? $web : 'https://'.$web) : null;
    $peta = 'https://www.google.com/maps?q='.config('magang.latitude').','.config('magang.longitude');

    $ajakanUrl = auth()->check() ? route('dashboard') : route('daftar');
    $ajakanTeks = auth()->check() ? 'Buka dashboard' : 'Daftar akun magang';

    $menu = [
        'layanan' => 'Layanan',
        'cara' => 'Cara daftar',
        'syarat' => 'Persyaratan',
        'tanya' => 'Tanya jawab',
        'kontak' => 'Kontak',
    ];

    $layanan = [
        ['ph-paper-plane-tilt', 'bg-biru', 'Pengajuan online', 'Isi data diri, pilih tanggal magang, lalu unggah surat pengajuan dan CV. Statusnya bisa kamu pantau sendiri.'],
        ['ph-map-pin', 'bg-[#1493c4]', 'Presensi lokasi', 'Presensi masuk dan pulang lewat HP. Lokasimu tercatat sebagai pengganti tanda tangan di kertas.'],
        ['ph-notebook', 'bg-biru-tua', 'Logbook harian', 'Tulis kegiatanmu setiap hari kerja. Admin meninjau dan menyetujuinya langsung di web.'],
    ];

    $langkah = [
        ['Buat akun', 'Cukup dengan nama, email, dan kata sandi.'],
        ['Kirim pengajuan', 'Lengkapi formulir dan unggah berkas dalam bentuk PDF.'],
        ['Mulai magang', 'Setelah diterima, menu presensi dan logbook aktif sesuai tanggal magangmu.'],
    ];

    $berkas = [
        ['ph-envelope-simple', 'Surat pengajuan', 'Surat pengantar magang dari kampus.', 'Wajib'],
        ['ph-identification-card', 'CV', 'Daftar riwayat hidup terbaru.', 'Wajib'],
        ['ph-file-text', 'Proposal magang', 'Lampirkan kalau kampusmu memintanya.', 'Opsional'],
        ['ph-kanban', 'Rencana mini projek', 'Cukup ditulis di formulir.', 'Opsional'],
    ];

    $tanya = [
        ['Siapa yang bisa mengajukan magang?', 'Mahasiswa yang ingin magang di BPS Kota Kediri, baik untuk konversi mata kuliah maupun magang mandiri.'],
        ['Berkas apa saja yang wajib diunggah?', 'Surat pengajuan dan CV dalam bentuk PDF, masing masing maksimal 2 MB. Proposal boleh dikosongkan.'],
        ['Apakah saya harus memilih bidang?', 'Tidak harus. Bidang boleh kamu pilih sesuai minat, atau dikosongkan.'],
        ['Bagaimana saya tahu pengajuan diterima?', 'Status pengajuan tampil di akunmu dan berubah saat admin memprosesnya.'],
        ['Kalau ditolak, bisa mengajukan lagi?', 'Bisa. Kamu boleh mengirim pengajuan baru setelah pengajuan sebelumnya ditolak.'],
        ['Jam berapa presensi dilakukan?', "Presensi masuk paling lambat pukul $batasMasuk, lewat dari itu tercatat terlambat. Presensi pulang dibuka pukul $bukaPulang."],
        ['Bagaimana kalau saya di luar area kantor?', 'Presensi tetap bisa dikirim dengan memilih alasan. Presensi tersebut akan ditinjau oleh admin.'],
        ['Kapan logbook diisi?', "Logbook dibuka pukul $bukaLogbook dan diisi di hari yang sama sebelum pukul 24.00."],
    ];

    $tagline = [
        'Magang tanpa berkas tercecer.',
        'Dari pengajuan sampai logbook,',
        'tercatat di satu tempat.',
    ];
@endphp

@push('gaya')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
<style>
    .skl { font-family: 'Poppins', sans-serif; }
    .skl h1, .skl h2, .skl h3 { text-wrap: balance; }
    .skl p { text-wrap: pretty; }

    .heading-1 { font-size: 2.25rem; line-height: 2.5rem; font-weight: 600; }
    .heading-2 { font-size: 1.875rem; line-height: 2.25rem; font-weight: 600; }
    .heading-3 { font-size: 1.5rem; line-height: 2rem; font-weight: 600; }
    .heading-6 { font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; }
    .title-2 { font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; }
    .body-3 { font-size: 1rem; line-height: 1.5rem; font-weight: 400; }
    .body-5 { font-size: .875rem; line-height: 1.25rem; font-weight: 500; }
    .body-6 { font-size: .875rem; line-height: 1.25rem; font-weight: 400; }
    .caption-3 { font-size: .75rem; line-height: 1rem; font-weight: 600; }
    .button-md { font-size: 1rem; line-height: 1.5rem; font-weight: 600; }
    .button-sm { font-size: .875rem; line-height: 1.25rem; font-weight: 600; }

    @media (min-width: 1024px) {
        .heading-1 { font-size: 3.75rem; line-height: 1; }
        .heading-2 { font-size: 3rem; line-height: 1; }
        .heading-3 { font-size: 2.25rem; line-height: 2.5rem; }
    }

    .judul-hero {
        background: linear-gradient(to right, #000000, #666666);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 8px 12px; border-radius: 9999px; border: 2px solid transparent; cursor: pointer;
        transition: transform .5s cubic-bezier(.22,1,.36,1), background-color .3s cubic-bezier(.22,1,.36,1);
    }
    .btn-biru { background: #0a6c9f; color: #fff; }
    .btn-biru:hover { background: #07486d; transform: translateY(-2px); }
    .btn-putih { background: #fff; color: #07486d; }
    .btn-putih:hover { background: #e6f4fb; transform: translateY(-2px); }
    .btn-garis { border-color: #0a6c9f; color: #0a6c9f; }
    .btn-garis:hover { background: #e6f4fb; transform: translateY(-2px); }
    .btn:active { transform: scale(.98); }
    .skl a:focus-visible, .skl button:focus-visible, .skl summary:focus-visible { outline: 3px solid #29b9e7; outline-offset: 2px; }

    .melayang { animation: melayang 4s cubic-bezier(.45,0,.55,1) infinite; }
    .melayang-lambat { animation: melayang 6s cubic-bezier(.45,0,.55,1) infinite; }
    @keyframes melayang { 50% { transform: translateY(8px); } }

    .garis-menu { transition: transform .5s cubic-bezier(.22,1,.36,1), opacity .3s cubic-bezier(.22,1,.36,1); }
    .buka .garis-1 { transform: translateY(6px) rotate(45deg); }
    .buka .garis-2 { opacity: 0; }
    .buka .garis-3 { transform: translateY(-6px) rotate(-45deg); }

    #panel { opacity: 0; visibility: hidden; transition: opacity .3s cubic-bezier(.22,1,.36,1), visibility .3s; }
    #panel.buka { opacity: 1; visibility: visible; }
    #panel a { opacity: 0; transform: translateY(24px); transition: opacity .5s cubic-bezier(.22,1,.36,1), transform .5s cubic-bezier(.22,1,.36,1); }
    #panel.buka a { opacity: 1; transform: none; transition-delay: var(--jeda); }

    .menu-atas.aktif { background: #e6f4fb; color: #07486d; }

    .sembunyi { opacity: 0; transform: translateY(32px); }
    .muncul { transition: opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1); }

    .kata { opacity: .3; transition: opacity .5s cubic-bezier(.22,1,.36,1); }
    .kata.nyala { opacity: 1; }

    details summary { list-style: none; }
    details summary::-webkit-details-marker { display: none; }
    details .tanda { transition: transform .5s cubic-bezier(.22,1,.36,1); }
    details[open] .tanda { transform: rotate(45deg); }
    details[open] p { animation: jawab .5s cubic-bezier(.22,1,.36,1); }
    @keyframes jawab { from { opacity: 0; transform: translateY(-8px); } }

    @media (prefers-reduced-motion: reduce) {
        .melayang, .melayang-lambat, details[open] p { animation: none; }
        #panel a { transform: none; }
        .btn:hover, .btn:active { transform: none; }
    }
</style>
@endpush

<div class="skl overflow-x-clip bg-white text-teks">
    <a href="#konten" class="button-sm sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-60 focus:rounded-lg focus:bg-white focus:p-3">Langsung ke isi</a>

    {{-- Navbar --}}
    <header class="fixed inset-x-0 top-3 z-50 flex justify-center px-4">
        <div class="flex w-full items-center justify-between gap-6 rounded-full border border-white bg-white/75 py-2 pr-2 pl-6 shadow-sm backdrop-blur-md lg:w-auto">
            <a href="{{ route('beranda') }}" class="relative flex items-center gap-2">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" class="size-8 rounded-lg object-contain">
                @else
                    <span class="absolute -left-2 size-6 rotate-45 rounded-sm bg-[#8fdcf7]"></span>
                @endif
                <strong class="button-md relative tracking-widest">SIMMAGANG</strong>
            </a>

            <nav class="hidden lg:flex" aria-label="Menu utama">
                @foreach ($menu as $id => $nama)
                    <a href="#{{ $id }}" class="menu-atas body-5 rounded-full px-3 py-2 hover:bg-biru-muda">{{ $nama }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @guest
                    <span class="max-sm:hidden"><a href="{{ route('login') }}" class="btn button-sm">Masuk</a></span>
                    <a href="{{ route('daftar') }}" class="btn btn-biru button-sm">Daftar</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-biru button-sm">Dashboard</a>
                @endguest

                <button type="button" id="tombol-menu" class="grid size-10 cursor-pointer place-items-center rounded-full lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="panel">
                    <span class="flex w-5 flex-col gap-1">
                        <span class="garis-menu garis-1 h-0.5 rounded-full bg-teks"></span>
                        <span class="garis-menu garis-2 h-0.5 rounded-full bg-teks"></span>
                        <span class="garis-menu garis-3 h-0.5 rounded-full bg-teks"></span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <div id="panel" class="fixed inset-0 z-40 flex flex-col gap-2 bg-white/95 px-8 pt-24 backdrop-blur-xl lg:hidden">
        @foreach ($menu as $id => $nama)
            <a href="#{{ $id }}" class="heading-3 py-2" style="--jeda: {{ $loop->index * 60 }}ms">{{ $nama }}</a>
        @endforeach
        @guest
            <a href="{{ route('login') }}" class="heading-3 py-2 text-biru" style="--jeda: 300ms">Masuk</a>
        @endguest
    </div>

    <div id="konten" role="main">
        {{-- Hero --}}
        <section class="bg-biru-muda">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 pt-24 lg:grid-cols-[1.3fr_1fr] lg:pt-32">
                <div class="text-center lg:text-left">
                    <p class="body-5 mb-4 inline-flex items-center gap-2 rounded-full bg-white px-3 py-2">
                        <span class="size-2 rounded-full {{ $penuh ? 'bg-red-500' : 'bg-green-500' }}"></span>
                        {{ $penuh ? 'Kuota magang sedang penuh' : 'Penerimaan magang dibuka' }}
                    </p>
                    <h1 class="heading-1 judul-hero mx-auto max-w-[680px] lg:mx-0">{{ Situs::ambil('hero_judul') }}</h1>
                    <p class="title-2 mx-auto mt-6 max-w-[680px] text-abu lg:mx-0">{{ Situs::ambil('hero_deskripsi') }}</p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                        <a href="{{ $ajakanUrl }}" class="btn btn-biru button-md">{{ $ajakanTeks }}</a>
                        <a href="#cara" class="button-md inline-flex items-center gap-3">
                            <span class="grid size-12 place-items-center rounded-full bg-white text-xl text-biru shadow-sm"><i class="ph ph-arrow-down"></i></span>
                            Lihat cara daftar
                        </a>
                    </div>

                    <p class="body-6 mt-6 text-abu">
                        @if ($pesertaAktif > 0)
                            {{ $pesertaAktif }} peserta sedang magang.
                        @endif
                        {{ $sisa === null ? 'Pendaftaran terbuka.' : "Sisa kuota $sisa orang." }}
                    </p>
                </div>

                <div class="relative mx-auto w-full max-w-md" aria-hidden="true">
                    <div class="absolute inset-x-8 top-8 bottom-0 rounded-t-full bg-[#bfe6f7]"></div>

                    @if ($hero)
                        <img src="{{ $hero }}" alt="" class="relative mx-auto h-112 w-4/5 rounded-t-full object-cover">
                    @else
                        <div class="relative mx-auto flex h-112 w-3/5 min-w-60 flex-col rounded-t-3xl bg-white p-4 shadow-xl">
                            <p class="caption-3 text-abu">Tampilan presensi</p>
                            <p class="heading-3 mt-2">07.52</p>
                            <p class="body-6 text-abu">Senin, hari kerja</p>
                            <div class="relative mt-4 grid h-40 place-items-center rounded-lg bg-biru-muda">
                                <span class="absolute size-32 rounded-full border-2 border-dashed border-biru/40"></span>
                                <i class="ph ph-map-pin text-5xl text-biru"></i>
                            </div>
                            <p class="body-5 mt-4 flex items-center gap-2"><i class="ph ph-check-circle text-xl text-green-600"></i> Di area kantor</p>
                            <p class="btn btn-biru button-sm mt-auto">Presensi masuk</p>
                        </div>
                    @endif

                    <div class="melayang absolute top-44 left-0 flex items-center gap-3 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                        <span class="grid size-8 place-items-center rounded-lg bg-biru text-white"><i class="ph ph-clock"></i></span>
                        <span class="caption-3">Batas masuk<br>{{ $batasMasuk }}</span>
                    </div>
                    <div class="melayang-lambat absolute top-20 right-0 grid size-16 place-items-center rounded-2xl bg-[#29b9e7] text-3xl text-white shadow-lg">
                        <i class="ph ph-chart-bar"></i>
                    </div>
                    <div class="melayang-lambat absolute bottom-16 left-0 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                        <p class="caption-3">Logbook hari ini</p>
                        <p class="body-6 text-abu">Dibuka {{ $bukaLogbook }}</p>
                    </div>
                    <div class="melayang absolute top-56 right-0 flex items-center gap-2 rounded-lg bg-white/90 p-3 shadow-lg backdrop-blur">
                        <i class="ph ph-confetti text-2xl text-biru"></i>
                        <span class="caption-3">Pengajuan diterima</span>
                    </div>
                </div>
            </div>

            <svg class="relative -mt-12 block h-24 w-full text-white" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M600,112.77C268.63,112.77,0,65.52,0,7.23V120H1200V7.23C1200,65.52,931.37,112.77,600,112.77Z" fill="currentColor"/>
            </svg>
        </section>

        {{-- Daftar bidang --}}
        @if ($bidang->isNotEmpty())
            <section class="px-6 pt-8">
                <h2 class="body-5 text-center text-abu">{{ $bidang->count() }} bidang di BPS Kota Kediri</h2>
                <ul class="mx-auto mt-4 flex max-w-4xl flex-wrap justify-center gap-x-8 gap-y-3">
                    @foreach ($bidang as $item)
                        <li class="title-2 text-biru-tua/60">{{ $item->nama }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- Layanan --}}
        <section id="layanan" class="scroll-mt-24 px-6 pt-24">
            <div class="mx-auto max-w-xl text-center" data-muncul>
                <h2 class="heading-3">Satu web untuk seluruh masa magang</h2>
                <p class="body-3 mt-4 text-abu">SIMMAGANG mengurus pengajuan, presensi, dan logbook magang di BPS Kota Kediri.</p>
            </div>

            <div class="mx-auto mt-20 grid max-w-6xl gap-16 md:grid-cols-3 md:gap-6">
                @foreach ($layanan as [$ikon, $warna, $judul, $isi])
                    <article class="rounded-2xl bg-white px-6 pb-8 text-center shadow-xl shadow-biru-tua/10" data-muncul>
                        <div class="{{ $warna }} mx-auto grid size-16 -translate-y-8 place-items-center rounded-full text-3xl text-white shadow-lg">
                            <i class="ph {{ $ikon }}"></i>
                        </div>
                        <h3 class="heading-6">{{ $judul }}</h3>
                        <p class="body-3 mt-3 text-abu">{{ $isi }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Cara daftar --}}
        <section id="cara" class="scroll-mt-24 px-6 pt-24">
            <div class="mx-auto max-w-xl text-center" data-muncul>
                <h2 class="heading-3">Tiga langkah sampai mulai magang</h2>
            </div>

            <ol class="mx-auto mt-12 grid max-w-5xl gap-8 md:grid-cols-3">
                @foreach ($langkah as [$judul, $isi])
                    <li class="text-center" data-muncul>
                        <span class="heading-6 mx-auto grid size-12 place-items-center rounded-full border-2 border-biru text-biru">{{ $loop->iteration }}</span>
                        <h3 class="heading-6 mt-4">{{ $judul }}</h3>
                        <p class="body-3 mt-2 text-abu">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>

            @guest
                <div class="mx-auto mt-16 grid max-w-4xl gap-6 md:grid-cols-2">
                    <div class="rounded-2xl bg-biru-tua p-8 text-center text-white" data-muncul>
                        <h3 class="heading-6">Belum punya akun</h3>
                        <p class="body-3 mt-2 mb-6">Buat akun untuk mulai mengajukan magang.</p>
                        <a href="{{ route('daftar') }}" class="btn btn-putih button-sm">Daftar akun magang</a>
                    </div>
                    <div class="rounded-2xl bg-biru p-8 text-center text-white" data-muncul>
                        <h3 class="heading-6">Sudah punya akun</h3>
                        <p class="body-3 mt-2 mb-6">Cek status pengajuan atau isi presensi.</p>
                        <a href="{{ route('login') }}" class="btn btn-putih button-sm">Masuk ke akun</a>
                    </div>
                </div>
            @endguest
        </section>

        {{-- Fitur: status --}}
        <section class="mx-auto grid max-w-6xl items-center gap-16 px-6 pt-24 md:grid-cols-2">
            <div data-muncul>
                <h2 class="heading-3">Status pengajuan bisa dipantau sendiri</h2>
                <p class="body-3 mt-4 text-abu">Tidak perlu bertanya lewat chat. Buka akunmu untuk melihat apakah pengajuan baru dikirim, sedang diproses, diterima, atau ditolak.</p>
            </div>
            <div class="relative" data-muncul>
                <span class="melayang absolute -top-4 -left-3 size-24 rounded-lg bg-[#29b9e7]"></span>
                <span class="melayang-lambat absolute -right-3 -bottom-4 size-32 rounded-lg bg-biru"></span>
                <ul class="relative space-y-3 rounded-2xl border border-garis bg-white p-4 shadow-xl">
                    <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-paper-plane-tilt text-2xl text-biru"></i> Pengajuan terkirim</li>
                    <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-hourglass-medium text-2xl text-biru"></i> Sedang diproses admin</li>
                    <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-check-circle text-2xl text-green-600"></i> Diterima magang</li>
                </ul>
            </div>
        </section>

        {{-- Fitur: logbook --}}
        <section class="mx-auto grid max-w-6xl items-center gap-16 px-6 pt-24 md:grid-cols-2">
            <div class="relative max-md:order-2" data-muncul>
                <span class="absolute -top-8 left-4 size-32 rounded-full bg-[#bfe6f7]"></span>
                <span class="absolute right-8 -bottom-6 size-24 rounded-full bg-biru/30"></span>
                <div class="relative rounded-2xl border border-garis bg-white p-4 shadow-xl">
                    <p class="caption-3 text-abu">Contoh logbook</p>
                    <p class="body-3 mt-2 rounded-lg bg-biru-muda p-3">Membantu memeriksa kelengkapan isian survei dan merapikan data ke dalam tabel.</p>
                    <p class="body-5 mt-3 flex items-center gap-2"><i class="ph ph-seal-check text-xl text-green-600"></i> Disetujui admin</p>
                </div>
            </div>
            <div data-muncul>
                <h2 class="heading-3">Logbook rapi sejak hari pertama</h2>
                <p class="body-3 mt-4 text-abu">Catatan kegiatan tersimpan per tanggal, jadi kamu tidak perlu menyusun ulang dari ingatan saat masa magang selesai.</p>
            </div>
        </section>

        {{-- Tagline --}}
        <section class="mx-auto max-w-[680px] px-6 py-32 text-center">
            <p class="heading-3">
                @foreach ($tagline as $baris)
                    <span class="block text-balance">
                        @foreach (explode(' ', $baris) as $kata)
                            <span class="kata">{{ $kata }}</span>
                        @endforeach
                    </span>
                @endforeach
            </p>
        </section>

        {{-- Persyaratan --}}
        <section id="syarat" class="scroll-mt-24 bg-biru-muda px-6 py-24">
            <div class="mx-auto grid max-w-6xl items-center gap-12 md:grid-cols-2">
                <div data-muncul>
                    <h2 class="heading-3">Siapkan berkas sebelum mendaftar</h2>
                    <p class="body-3 mt-4 mb-8 text-abu">Semua berkas dalam bentuk PDF dengan ukuran maksimal 2 MB per berkas.</p>
                    <a href="{{ $ajakanUrl }}" class="btn btn-garis button-md">{{ $ajakanTeks }}</a>
                </div>
                <ul class="space-y-4">
                    @foreach ($berkas as [$ikon, $judul, $isi, $tanda])
                        <li class="flex items-center gap-4 rounded-2xl bg-white p-4" data-muncul>
                            <span class="grid size-12 flex-none place-items-center rounded-full bg-biru-muda text-2xl text-biru"><i class="ph {{ $ikon }}"></i></span>
                            <span class="flex-1">
                                <strong class="title-2 block">{{ $judul }}</strong>
                                <span class="body-6 block text-abu">{{ $isi }}</span>
                            </span>
                            <span class="caption-3 {{ $tanda === 'Wajib' ? 'text-biru' : 'text-abu' }}">{{ $tanda }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Tentang BPS --}}
        <section class="mx-auto grid max-w-6xl items-center gap-12 px-6 pt-24 md:grid-cols-2">
            <div data-muncul>
                @if ($tentang)
                    <img src="{{ $tentang }}" alt="Kantor BPS Kota Kediri" class="aspect-4/3 w-full rounded-2xl object-cover">
                @else
                    <div class="grid aspect-4/3 place-items-center rounded-2xl bg-biru-muda text-9xl text-biru"><i class="ph ph-buildings"></i></div>
                @endif
            </div>
            <div data-muncul>
                <h2 class="heading-3">{{ Situs::ambil('tentang_judul') }}</h2>
                <p class="body-3 mt-4 whitespace-pre-line text-abu">{{ Situs::ambil('tentang_isi') }}</p>
            </div>
        </section>

        {{-- Tanya jawab --}}
        <section id="tanya" class="mx-auto max-w-3xl scroll-mt-24 px-6 pt-24">
            <h2 class="heading-3 mb-8 text-center" data-muncul>Pertanyaan yang sering diajukan</h2>
            <div class="space-y-3">
                @foreach ($tanya as [$soal, $jawab])
                    <details class="rounded-2xl border border-garis" data-muncul>
                        <summary class="title-2 flex cursor-pointer items-center justify-between gap-4 rounded-2xl p-4 hover:bg-biru-muda">
                            {{ $soal }}
                            <i class="ph ph-plus tanda text-biru"></i>
                        </summary>
                        <p class="body-3 px-4 pt-2 pb-4 text-abu">{{ $jawab }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- Ajakan akhir --}}
        <section class="px-6 pt-24">
            <div class="mx-auto max-w-6xl rounded-3xl bg-biru px-6 py-16 text-center text-white" data-muncul>
                <h2 class="heading-3">Siap mengirim pengajuanmu?</h2>
                <p class="body-3 mt-4 mb-8">Membuat akun gratis. Berkas bisa kamu unggah setelah masuk.</p>
                <a href="{{ $ajakanUrl }}" class="btn btn-putih button-md">{{ $ajakanTeks }}</a>
            </div>
        </section>

        {{-- Kontak --}}
        <section id="kontak" class="mx-auto max-w-6xl scroll-mt-24 px-6 py-24">
            <h2 class="heading-3 mb-8 text-center" data-muncul>Hubungi BPS Kota Kediri</h2>
            <div class="grid gap-8 text-center sm:grid-cols-2 lg:grid-cols-4">
                <div data-muncul>
                    <i class="ph ph-map-pin text-3xl text-biru"></i>
                    <p class="body-3 mt-2 wrap-anywhere">{{ $alamat }}</p>
                    <a href="{{ $peta }}" target="_blank" rel="noopener" class="button-sm mt-2 inline-block text-biru underline">Lihat di peta</a>
                </div>
                <div data-muncul>
                    <i class="ph ph-phone text-3xl text-biru"></i>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $telepon) }}" class="body-3 mt-2 block wrap-anywhere">{{ $telepon }}</a>
                </div>
                <div data-muncul>
                    <i class="ph ph-envelope-simple text-3xl text-biru"></i>
                    <a href="mailto:{{ $surel }}" class="body-3 mt-2 block wrap-anywhere">{{ $surel }}</a>
                </div>
                <div data-muncul>
                    <i class="ph ph-globe text-3xl text-biru"></i>
                    @if ($webUrl)
                        <a href="{{ $webUrl }}" target="_blank" rel="noopener" class="body-3 mt-2 block wrap-anywhere">{{ $web }}</a>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <footer class="bg-biru-tua px-6 py-12 text-center text-white">
        <p class="heading-6 tracking-widest">SIMMAGANG</p>
        <p class="body-6 mt-2">Sistem Informasi Manajemen Magang BPS Kota Kediri</p>
        <div class="body-5 mt-6 flex flex-wrap justify-center gap-6">
            @foreach ($menu as $id => $nama)
                <a href="#{{ $id }}" class="hover:underline">{{ $nama }}</a>
            @endforeach
        </div>
        <p class="body-6 mt-6">&copy; {{ date('Y') }} BPS Kota Kediri</p>
    </footer>
</div>

<script>
    const tombol = document.getElementById('tombol-menu');
    const panel = document.getElementById('panel');

    function aturMenu(buka) {
        tombol.classList.toggle('buka', buka);
        panel.classList.toggle('buka', buka);
        tombol.setAttribute('aria-expanded', buka);
        tombol.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
        document.body.style.overflow = buka ? 'hidden' : '';
    }

    tombol.addEventListener('click', () => aturMenu(!panel.classList.contains('buka')));
    panel.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => aturMenu(false)));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && aturMenu(false));

    const penanda = new IntersectionObserver((daftar) => {
        daftar.forEach((d) => {
            document.querySelector(`.menu-atas[href="#${d.target.id}"]`)?.classList.toggle('aktif', d.isIntersecting);
        });
    }, { rootMargin: '-40% 0px -55% 0px' });
    document.querySelectorAll('section[id]').forEach((s) => penanda.observe(s));

    const tenang = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const kata = document.querySelectorAll('.kata');

    if (tenang) {
        kata.forEach((k) => k.classList.add('nyala'));
    } else {
        const penyala = new IntersectionObserver((daftar) => {
            daftar.filter((d) => d.isIntersecting).forEach((d, urutan) => {
                d.target.style.transitionDelay = `${urutan * 80}ms`;
                d.target.classList.add('nyala');
                penyala.unobserve(d.target);
            });
        }, { rootMargin: '0px 0px -30% 0px' });
        kata.forEach((k) => penyala.observe(k));

        const pengungkap = new IntersectionObserver((daftar) => {
            daftar.forEach((d) => {
                if (!d.isIntersecting) return;
                d.target.classList.add('muncul');
                d.target.classList.remove('sembunyi');
                pengungkap.unobserve(d.target);
            });
        }, { rootMargin: '0px 0px -10% 0px' });

        document.querySelectorAll('[data-muncul]').forEach((el) => {
            el.classList.add('sembunyi');
            pengungkap.observe(el);
        });
    }
</script>
@endsection