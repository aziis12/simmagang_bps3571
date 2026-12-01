@extends('layouts.dasar')

@section('judul', 'Beranda')

@section('isi')
<header class="atas">
    <div class="wadah">
        @include('partials.logo')
        <div class="atas-tombol">
            @auth
                <a href="{{ route('dashboard') }}" class="tombol">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="tombol garis">Masuk</a>
                <a href="{{ route('daftar') }}" class="tombol">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<section class="hero">
    <div class="wadah">
        <h1>Ajukan magang di BPS Kota Kediri secara online</h1>
        <p>Daftar, kirim berkas, dan pantau status pengajuanmu dalam satu website.</p>
        <div class="hero-tombol">
            <a href="{{ route('daftar') }}" class="tombol putih">Daftar Sekarang</a>
            <a href="#langkah" class="tombol garis-putih">Lihat Langkahnya</a>
        </div>
    </div>
</section>

<section class="bagian" id="langkah">
    <div class="wadah">
        <h2>Langkah Pengajuan</h2>
        <div class="kisi">
            @foreach ([
                ['bi-person-plus', 'Daftar Akun', 'Buat akun dan isi data dirimu.'],
                ['bi-file-earmark-arrow-up', 'Kirim Pengajuan', 'Pilih tanggal magang, lalu unggah surat pengajuan dan CV.'],
                ['bi-hourglass-split', 'Tunggu Verifikasi', 'Admin akan menerima, meminta revisi, atau menolak.'],
                ['bi-briefcase', 'Mulai Magang', 'Jika diterima, menu absen dan logbook aktif saat magang dimulai.'],
                ['bi-journal-check', 'Absen dan Logbook', 'Isi setiap hari kerja, Senin sampai Jumat.'],
            ] as [$ikon, $judul, $isi])
                <div class="kartu">
                    <div class="ikon"><i class="bi {{ $ikon }}"></i></div>
                    <small>Langkah {{ $loop->iteration }}</small>
                    <h3>{{ $judul }}</h3>
                    <p>{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bagian muda">
    <div class="wadah">
        <h2>Berkas yang Disiapkan</h2>
        <div class="kisi">
            <div class="kartu">
                <div class="ikon"><i class="bi bi-envelope-paper"></i></div>
                <h3>Surat Pengajuan</h3>
                <p>Surat pengantar magang dari kampus dalam bentuk PDF.</p>
            </div>
            <div class="kartu">
                <div class="ikon"><i class="bi bi-person-vcard"></i></div>
                <h3>CV</h3>
                <p>Daftar riwayat hidup terbaru dalam bentuk PDF.</p>
            </div>
        </div>
    </div>
</section>

<section class="bagian" id="kontak">
    <div class="wadah">
        <h2>Hubungi Kami</h2>
        <div class="kisi">
            <div class="kartu">
                <div class="ikon"><i class="bi bi-geo-alt"></i></div>
                <h3>Alamat</h3>
                <p>Jl. Penanggungan No. 14-G, Kota Kediri, Jawa Timur</p>
            </div>
            <div class="kartu">
                <div class="ikon"><i class="bi bi-telephone"></i></div>
                <h3>Telepon</h3>
                <p>(0354) 773238</p>
            </div>
            <div class="kartu">
                <div class="ikon"><i class="bi bi-envelope"></i></div>
                <h3>Email</h3>
                <p>bps3571@bps.go.id</p>
            </div>
            <div class="kartu">
                <div class="ikon"><i class="bi bi-globe"></i></div>
                <h3>Website</h3>
                <p><a href="https://kedirikota.bps.go.id" target="_blank">kedirikota.bps.go.id</a></p>
            </div>
        </div>
    </div>
</section>

<footer class="bawah">
    &copy; {{ date('Y') }} SIMMAGANG BPS Kota Kediri
</footer>
@endsection