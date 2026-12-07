@extends('layouts.dasar')
@use('App\Models\Situs')

@section('judul', 'Beranda')

@section('isi')
@php
    $hero = Situs::gambar('hero_gambar');
    $tentang = Situs::gambar('tentang_gambar');
    $penuh = $periode?->penuh() ?? false;
    $sisa = $periode?->sisaKuota();

    $alamat = Situs::ambil('alamat');
    $telepon = Situs::ambil('telepon');
    $surel = Situs::ambil('email');
    $web = Situs::ambil('website');
    $webUrl = $web ? (str_starts_with($web, 'http') ? $web : 'https://'.$web) : null;
    $peta = 'https://www.google.com/maps?q='.config('magang.latitude').','.config('magang.longitude');

    $kartu = 'rounded-2xl border border-garis bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md';
    $ikon = 'mb-4 grid size-12 place-items-center rounded-xl bg-biru-muda text-2xl text-biru';

    $fitur = [
        ['bi-geo-alt', 'Presensi Berbasis Lokasi', 'Presensi masuk dan pulang dicek lewat lokasi sehingga tercatat rapi dan transparan.'],
        ['bi-journal-text', 'Logbook Harian', 'Catat kegiatan setiap hari kerja, lalu admin memeriksa dan menyetujuinya.'],
        ['bi-bell', 'Notifikasi Langsung', 'Kabar status pengajuan dan logbook sampai ke HP, bahkan saat web ditutup.'],
        ['bi-file-earmark-pdf', 'Laporan Otomatis', 'Rekap kehadiran dan logbook per bulan tersedia dalam bentuk PDF.'],
    ];

    $langkah = [
        ['Daftar Akun', 'Buat akun cukup dengan email dan password.'],
        ['Kirim Pengajuan', 'Isi data diri, pilih tanggal magang, lalu unggah surat pengajuan dan CV.'],
        ['Tunggu Verifikasi', 'Admin akan menerima atau menolak pengajuanmu.'],
        ['Mulai Magang', 'Jika diterima, menu presensi dan logbook aktif saat magang dimulai.'],
        ['Presensi dan Logbook', 'Isi setiap hari kerja, Senin sampai Jumat.'],
    ];

    $berkas = [
        ['bi-envelope-paper', 'Surat Pengajuan', 'Surat pengantar magang dari kampus dalam bentuk PDF.'],
        ['bi-person-vcard', 'CV', 'Daftar riwayat hidup terbaru dalam bentuk PDF.'],
        ['bi-file-earmark-text', 'Proposal (opsional)', 'Proposal magang dalam bentuk PDF, boleh dikosongkan.'],
        ['bi-kanban', 'Rencana Mini Projek (opsional)', 'Cukup ditulis di formulir, tidak perlu unggah berkas.'],
    ];

    $ikonBidang = ['people', 'graph-up', 'box-seam', 'shop', 'globe-asia-australia', 'cpu'];
@endphp

<header class="sticky top-0 z-20 border-b border-garis bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-5 py-3">
        @include('partials.logo')

        <nav class="flex gap-7 text-sm font-semibold text-teks max-md:hidden">
            <a href="#tentang" class="hover:text-biru">Tentang</a>
            <a href="#bidang" class="hover:text-biru">Bidang</a>
            <a href="#alur" class="hover:text-biru">Alur</a>
            <a href="#kontak" class="hover:text-biru">Kontak</a>
        </nav>

        <div class="flex gap-2">
            @auth
                <x-tombol kecil :href="route('dashboard')">Dashboard</x-tombol>
            @else
                <x-tombol kecil gaya="garis" :href="route('login')">Masuk</x-tombol>
                <x-tombol kecil :href="route('daftar')">Daftar</x-tombol>
            @endauth
        </div>
    </div>
</header>

<section class="relative isolate overflow-hidden bg-biru-tua text-white">
    @if ($hero)
        <img src="{{ $hero }}" alt="" class="absolute inset-0 -z-10 size-full object-cover">
    @endif
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-biru-tua/95 via-biru-tua/80 to-biru/40"></div>
    <div class="absolute -right-20 -bottom-24 -z-10 size-96 rounded-full bg-white/5"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-16 md:grid-cols-[1.4fr_1fr] md:py-24">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-4 py-1 text-sm font-semibold">
                <i class="bi bi-circle-fill text-[8px] {{ $penuh ? 'text-red-400' : 'text-green-400' }}"></i>
                {{ $penuh ? 'Kuota magang sedang penuh' : 'Penerimaan magang dibuka' }}
            </span>
            <h1 class="mt-5 text-3xl leading-tight font-extrabold md:text-5xl">{{ Situs::ambil('hero_judul') }}</h1>
            <p class="mt-4 max-w-xl text-lg text-sky-100">{{ Situs::ambil('hero_deskripsi') }}</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <x-tombol gaya="putih" :href="route('daftar')">Daftar Sekarang</x-tombol>
                <x-tombol gaya="garis-putih" href="#alur">Lihat Alur</x-tombol>
            </div>
        </div>

        <div class="rounded-2xl border border-white/20 bg-white/10 p-6 backdrop-blur">
            <h2 class="mb-4 text-lg font-bold">Informasi Magang</h2>
            <dl class="space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-3">
                    <dt class="text-sky-100">Bidang tersedia</dt>
                    <dd class="text-2xl font-bold">{{ $bidang->count() }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-3">
                    <dt class="text-sky-100">Peserta magang aktif</dt>
                    <dd class="text-2xl font-bold">{{ $pesertaAktif }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-sky-100">Sisa kuota</dt>
                    <dd class="text-2xl font-bold">{{ $sisa === null ? 'Terbuka' : $sisa }}</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<section class="scroll-mt-20 py-16" id="tentang">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-2">
        <div class="aspect-4/3 overflow-hidden rounded-3xl bg-linear-to-br from-biru-muda to-sky-200 shadow-lg">
            @if ($tentang)
                <img src="{{ $tentang }}" alt="Kantor BPS Kota Kediri" class="size-full object-cover">
            @else
                <div class="grid size-full place-items-center text-8xl text-biru/40"><i class="bi bi-buildings"></i></div>
            @endif
        </div>

        <div>
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Tentang Kami</small>
            <h2 class="mt-2 text-3xl font-bold">{{ Situs::ambil('tentang_judul') }}</h2>
            <p class="mt-4 whitespace-pre-line text-abu">{{ Situs::ambil('tentang_isi') }}</p>
        </div>
    </div>
</section>

<section class="bg-biru-muda py-16">
    <div class="mx-auto max-w-6xl px-5">
        <div class="mb-9 text-center">
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Kenapa SIMMAGANG</small>
            <h2 class="mt-2 text-3xl font-bold">Magang Tertata dari Awal sampai Akhir</h2>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($fitur as [$bi, $judul, $isi])
                <div class="{{ $kartu }}">
                    <div class="{{ $ikon }}"><i class="bi {{ $bi }}"></i></div>
                    <h3 class="mb-1 text-lg font-bold">{{ $judul }}</h3>
                    <p class="text-abu">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="scroll-mt-20 py-16" id="bidang">
    <div class="mx-auto max-w-6xl px-5">
        <div class="mb-9 text-center">
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Penempatan</small>
            <h2 class="mt-2 text-3xl font-bold">Bidang Magang</h2>
            <p class="mt-2 text-abu">Pilih bidang yang kamu minati saat mengajukan magang.</p>
        </div>

        @if ($bidang->isEmpty())
            <p class="text-center text-abu">Daftar bidang belum tersedia.</p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($bidang as $item)
                    <div class="{{ $kartu }}">
                        <div class="{{ $ikon }}"><i class="bi bi-{{ $ikonBidang[$loop->index % count($ikonBidang)] }}"></i></div>
                        <h3 class="mb-1 text-lg font-bold">{{ $item->nama }}</h3>
                        <p class="text-abu">{{ $item->deskripsi ?: 'Bidang kerja tempat peserta magang ditempatkan dan belajar langsung.' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="scroll-mt-20 bg-biru-muda py-16" id="alur">
    <div class="mx-auto max-w-6xl px-5">
        <div class="mb-9 text-center">
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Cara Mendaftar</small>
            <h2 class="mt-2 text-3xl font-bold">Alur Pengajuan</h2>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-5">
            @foreach ($langkah as [$judul, $isi])
                <div class="relative rounded-2xl border border-garis bg-white p-5 shadow-sm">
                    <span class="mb-3 grid size-10 place-items-center rounded-full bg-biru text-lg font-bold text-white">{{ $loop->iteration }}</span>
                    <h3 class="mb-1 font-bold">{{ $judul }}</h3>
                    <p class="text-sm text-abu">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16">
    <div class="mx-auto max-w-6xl px-5">
        <div class="mb-9 text-center">
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Persyaratan</small>
            <h2 class="mt-2 text-3xl font-bold">Yang Perlu Disiapkan</h2>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($berkas as [$bi, $judul, $isi])
                <div class="{{ $kartu }}">
                    <div class="{{ $ikon }}"><i class="bi {{ $bi }}"></i></div>
                    <h3 class="mb-1 text-lg font-bold">{{ $judul }}</h3>
                    <p class="text-abu">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="px-5 pb-16">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-5 rounded-3xl bg-linear-to-r from-biru-tua to-biru p-8 text-white md:p-12">
        <div class="max-w-xl">
            <h2 class="text-2xl font-bold md:text-3xl">Siap memulai magangmu?</h2>
            <p class="mt-2 text-sky-100">Buat akun sekarang dan kirim pengajuanmu hari ini.</p>
        </div>
        <x-tombol gaya="putih" :href="route('daftar')">Daftar Sekarang</x-tombol>
    </div>
</section>

<section class="scroll-mt-20 bg-biru-muda py-16" id="kontak">
    <div class="mx-auto max-w-6xl px-5">
        <div class="mb-9 text-center">
            <small class="text-sm font-bold tracking-widest text-biru uppercase">Kontak</small>
            <h2 class="mt-2 text-3xl font-bold">Hubungi Kami</h2>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-4">
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-geo-alt"></i></div>
                <h3 class="mb-1 text-lg font-bold">Alamat</h3>
                <p class="wrap-anywhere text-abu">{{ $alamat }}</p>
                <a href="{{ $peta }}" target="_blank" class="mt-2 inline-block text-sm font-semibold text-biru">Lihat di peta</a>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-telephone"></i></div>
                <h3 class="mb-1 text-lg font-bold">Telepon</h3>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $telepon) }}" class="wrap-anywhere text-abu">{{ $telepon }}</a>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-envelope"></i></div>
                <h3 class="mb-1 text-lg font-bold">Email</h3>
                <a href="mailto:{{ $surel }}" class="wrap-anywhere text-abu">{{ $surel }}</a>
            </div>
            <div class="{{ $kartu }}">
                <div class="{{ $ikon }}"><i class="bi bi-globe"></i></div>
                <h3 class="mb-1 text-lg font-bold">Website</h3>
                @if ($webUrl)
                    <a href="{{ $webUrl }}" target="_blank" class="wrap-anywhere text-abu">{{ $web }}</a>
                @endif
            </div>
        </div>
    </div>
</section>

<footer class="bg-biru-tua text-sky-100">
    <div class="mx-auto grid max-w-6xl gap-8 px-5 py-10 md:grid-cols-3">
        <div>
            <strong class="text-lg text-white">SIMMAGANG</strong>
            <p class="mt-2 text-sm">Sistem Informasi Manajemen Magang BPS Kota Kediri.</p>
        </div>
        <div class="text-sm">
            <strong class="mb-2 block text-white">Menu</strong>
            <div class="flex flex-col gap-1.5">
                <a href="#tentang">Tentang</a>
                <a href="#bidang">Bidang Magang</a>
                <a href="#alur">Alur Pengajuan</a>
                <a href="#kontak">Kontak</a>
            </div>
        </div>
        <div class="text-sm">
            <strong class="mb-2 block text-white">Akses</strong>
            <div class="flex flex-col gap-1.5">
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('daftar') }}">Daftar</a>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 p-4 text-center text-sm">&copy; {{ date('Y') }} SIMMAGANG BPS Kota Kediri</div>
</footer>
@endsection