<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensi;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KalenderController;
use App\Http\Controllers\Admin\KuesionerController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbook;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuan;
use App\Http\Controllers\Admin\PenilaianAkhirController as AdminPenilaianAkhir;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenilaianController as AdminPenilaian;
use App\Http\Controllers\Admin\SertifikatController as AdminSertifikat;
use App\Http\Controllers\Admin\SitusController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\Mahasiswa\AbsensiController;
use App\Http\Controllers\Mahasiswa\BatalController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\LogbookController;
use App\Http\Controllers\Mahasiswa\PengajuanController;
use App\Http\Controllers\Mahasiswa\PenilaianAkhirController as MahasiswaPenilaianAkhir;
use App\Http\Controllers\Mahasiswa\PenilaianController as MahasiswaPenilaian;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\SertifikatController as MahasiswaSertifikat;
use App\Http\Controllers\NilaiAkhirController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PembimbingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/panduan', [BerandaController::class, 'panduan'])->name('panduan');
Route::view('/kebijakan-privasi', 'privasi')->name('privasi');
Route::view('/syarat-penggunaan', 'syarat')->name('syarat');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);

    Route::get('/lupa-password', [LupaPasswordController::class, 'formEmail'])->name('lupa');
    Route::post('/lupa-password', [LupaPasswordController::class, 'kirim'])->name('lupa.kirim')->middleware('throttle:3,1,kirim-otp');
    Route::get('/lupa-password/otp', [LupaPasswordController::class, 'formOtp'])->name('lupa.otp');
    Route::post('/lupa-password/otp', [LupaPasswordController::class, 'reset'])->name('lupa.reset')->middleware('throttle:10,1,cek-otp');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role.'.dashboard');
    })->name('dashboard');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update')->middleware('throttle:5,1');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::get('/notifikasi/hitung', [NotifikasiController::class, 'hitung'])->name('notifikasi.hitung');
    Route::get('/notifikasi/{notifikasi}/buka', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
    Route::put('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    Route::get('/chat/{mahasiswa}/belum', [ChatController::class, 'belum'])->name('chat.belum');
    Route::get('/chat/{mahasiswa}', [ChatController::class, 'pesan'])->name('chat.pesan');
    Route::post('/chat/{mahasiswa}', [ChatController::class, 'kirim'])->name('chat.kirim')->middleware('throttle:30,1,chat');
    Route::get('/nilai-akhir/template', [NilaiAkhirController::class, 'template'])->name('nilai-akhir.template');
    Route::get('/nilai-akhir/{pengajuan}/{jenis}/pratinjau', [NilaiAkhirController::class, 'pratinjau'])->name('nilai-akhir.pratinjau')->whereIn('jenis', ['rubrik', 'hasil']);
    Route::get('/nilai-akhir/{pengajuan}/{jenis}', [NilaiAkhirController::class, 'unduh'])->name('nilai-akhir.unduh')->whereIn('jenis', ['rubrik', 'hasil']);

    Route::middleware('role:pembimbing')->prefix('pembimbing')->name('pembimbing.')->group(function () {
        Route::get('/', [PembimbingController::class, 'index'])->name('dashboard');
        Route::post('/pilih', [PembimbingController::class, 'pilih'])->name('pilih');
        Route::post('/ganti', [PembimbingController::class, 'ganti'])->name('ganti');
        Route::get('/peserta', [PembimbingController::class, 'daftar'])->name('peserta.daftar');
        Route::get('/peserta/{pengajuan}', [PembimbingController::class, 'show'])->name('peserta');
        Route::put('/peserta/{pengajuan}/nilai', [PembimbingController::class, 'nilai'])->name('nilai');
        Route::delete('/peserta/{pengajuan}/nilai', [PembimbingController::class, 'hapusNilai'])->name('nilai.hapus');
        Route::get('/penilaian/rekap', [PembimbingController::class, 'rekapPenilaian'])->name('penilaian.rekap');
        Route::get('/penilaian', [PembimbingController::class, 'penilaian'])->name('penilaian');
        Route::get('/penilaian/{pengajuan}', [PembimbingController::class, 'penilaianDetail'])->name('penilaian.detail');
        Route::get('/nilai-akhir', [PembimbingController::class, 'nilaiAkhirDaftar'])->name('nilai-akhir');
        Route::get('/peserta/{pengajuan}/nilai-akhir', [PembimbingController::class, 'nilaiAkhir'])->name('nilai-akhir.peserta');
        Route::post('/peserta/{pengajuan}/nilai-akhir', [NilaiAkhirController::class, 'hasil'])->name('hasil');
    });

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [MahasiswaDashboard::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/foto', [ProfilController::class, 'foto'])->name('profil.foto');
        Route::delete('/profil/foto', [ProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');

        Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/buat', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan/{pengajuan}/berkas/{jenis}', [PengajuanController::class, 'berkas'])->name('pengajuan.berkas')->whereIn('jenis', ['surat', 'cv', 'proposal']);
        Route::get('/pengajuan/{pengajuan}/loa', [PengajuanController::class, 'loa'])->name('pengajuan.loa');
        Route::put('/pengajuan/{pengajuan}/lengkapi', [PengajuanController::class, 'lengkapi'])->name('pengajuan.lengkapi');
        Route::put('/pengajuan/{pengajuan}/batal', BatalController::class)->name('pengajuan.batal');

        Route::post('/pengajuan/berkas-sementara', [PengajuanController::class, 'unggahSementara'])->name('pengajuan.sementara');
        Route::delete('/pengajuan/berkas-sementara/{jenis}', [PengajuanController::class, 'hapusSementara'])->name('pengajuan.sementara.hapus')->whereIn('jenis', ['surat', 'cv', 'proposal']);

        Route::post('/pengajuan/{pengajuan}/rubrik', [NilaiAkhirController::class, 'rubrik'])->name('pengajuan.rubrik');

        Route::get('/presensi', [AbsensiController::class, 'index'])->name('absensi');
        Route::post('/presensi/masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk');
        Route::post('/presensi/pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang');
        Route::post('/presensi/izin', [AbsensiController::class, 'izin'])->name('absensi.izin');
        Route::post('/presensi/pulang-cepat', [AbsensiController::class, 'pulangCepat'])->name('absensi.pulang-cepat');

        Route::get('/penilaian', [MahasiswaPenilaian::class, 'index'])->name('penilaian');
        Route::get('/penilaian-akhir', [MahasiswaPenilaianAkhir::class, 'index'])->name('penilaian-akhir');

        Route::get('/sertifikat', [MahasiswaSertifikat::class, 'index'])->name('sertifikat');
        Route::post('/sertifikat/kuesioner', [MahasiswaSertifikat::class, 'kuesioner'])->name('sertifikat.kuesioner');
        Route::get('/sertifikat/unduh', [MahasiswaSertifikat::class, 'unduh'])->name('sertifikat.unduh');

        Route::get('/logbook', [LogbookController::class, 'index'])->name('logbook');
        Route::post('/logbook', [LogbookController::class, 'simpan'])->name('logbook.simpan');
        Route::put('/logbook/{logbook}', [LogbookController::class, 'ubah'])->name('logbook.ubah');
        Route::delete('/logbook/{logbook}', [LogbookController::class, 'hapus'])->name('logbook.hapus');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::put('/kebutuhan', [AdminDashboard::class, 'kebutuhan'])->name('kebutuhan');

        Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
        Route::get('/arsip/{pengajuan}/unduh', [ArsipController::class, 'satu'])->name('arsip.satu');
        Route::post('/arsip/unduh', [ArsipController::class, 'banyak'])->name('arsip.banyak');

        Route::get('/pengajuan', [AdminPengajuan::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [AdminPengajuan::class, 'show'])->name('pengajuan.show');
        Route::put('/pengajuan/{pengajuan}', [AdminPengajuan::class, 'update'])->name('pengajuan.update');
        Route::get('/pengajuan/{pengajuan}/berkas/{jenis}', [AdminPengajuan::class, 'berkas'])->name('pengajuan.berkas')->whereIn('jenis', ['surat', 'cv', 'proposal']);
        Route::get('/pengajuan/{pengajuan}/loa', [AdminPengajuan::class, 'loa'])->name('pengajuan.loa');
        Route::put('/pengajuan/{pengajuan}/pembimbing', [AdminPengajuan::class, 'pembimbing'])->name('pengajuan.pembimbing');

        Route::post('/template-nilai', [NilaiAkhirController::class, 'unggahTemplate'])->name('template-nilai');

        Route::get('/presensi', [AdminAbsensi::class, 'index'])->name('absensi');
        Route::get('/presensi/peserta/{pengajuan}', [AdminAbsensi::class, 'show'])->name('absensi.peserta');
        Route::get('/presensi/{absensi}/bukti', [AdminAbsensi::class, 'bukti'])->name('absensi.bukti');

        Route::get('/laporan/rekap/{bulan}', [LaporanController::class, 'rekapBulanan'])->name('laporan.rekap')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');
        Route::get('/laporan/absensi/{bulan}/{pengajuan}', [LaporanController::class, 'absensi'])->name('laporan.absensi')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');
        Route::get('/laporan/logbook/{pengajuan}', [LaporanController::class, 'logbook'])->name('laporan.logbook');
        Route::get('/laporan/rekap-logbook/{bulan}', [LaporanController::class, 'rekapLogbook'])->name('laporan.rekap-logbook')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');
        Route::get('/laporan/rekap-nilai/{bulan}', [\App\Http\Controllers\Admin\RekapNilaiController::class, 'index'])->name('laporan.rekap-nilai')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');

        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai');
        Route::post('/pegawai', [PegawaiController::class, 'simpan'])->name('pegawai.simpan');
        Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'ubah'])->name('pegawai.ubah');
        Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'hapus'])->name('pegawai.hapus');

        Route::get('/penilaian', [AdminPenilaian::class, 'index'])->name('penilaian');
        Route::get('/penilaian-akhir', [AdminPenilaianAkhir::class, 'index'])->name('penilaian-akhir');

        Route::get('/sertifikat', [AdminSertifikat::class, 'index'])->name('sertifikat');
        Route::post('/sertifikat/{pengajuan}', [AdminSertifikat::class, 'simpan'])->name('sertifikat.simpan');
        Route::get('/sertifikat/{pengajuan}/lihat', [AdminSertifikat::class, 'pratinjau'])->name('sertifikat.pratinjau');
        Route::get('/sertifikat/{pengajuan}/unduh', [AdminSertifikat::class, 'unduh'])->name('sertifikat.unduh');
        Route::delete('/sertifikat/{pengajuan}', [AdminSertifikat::class, 'hapus'])->name('sertifikat.hapus');

        Route::get('/kuesioner', [KuesionerController::class, 'index'])->name('kuesioner');
        Route::post('/kuesioner', [KuesionerController::class, 'simpan'])->name('kuesioner.simpan');
        Route::put('/kuesioner/{pertanyaan}', [KuesionerController::class, 'ubah'])->name('kuesioner.ubah');
        Route::delete('/kuesioner/{pertanyaan}', [KuesionerController::class, 'hapus'])->name('kuesioner.hapus');

        Route::get('/logbook', [AdminLogbook::class, 'index'])->name('logbook');
        Route::get('/logbook/peserta/{pengajuan}', [AdminLogbook::class, 'show'])->name('logbook.peserta');

        Route::get('/tampilan', [SitusController::class, 'edit'])->name('tampilan');
        Route::put('/tampilan/teks', [SitusController::class, 'teks'])->name('tampilan.teks');
        Route::put('/tampilan/gambar/{kunci}', [SitusController::class, 'unggah'])->name('tampilan.unggah');
        Route::delete('/tampilan/gambar/{kunci}', [SitusController::class, 'hapus'])->name('tampilan.hapus');
        Route::put('/tampilan/panduan', [SitusController::class, 'unggahPanduan'])->name('tampilan.panduan.unggah');
        Route::delete('/tampilan/panduan', [SitusController::class, 'hapusPanduan'])->name('tampilan.panduan.hapus');

        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/libur', [PengaturanController::class, 'tambahLibur'])->name('pengaturan.libur.tambah');
        Route::delete('/pengaturan/libur/{hariLibur}', [PengaturanController::class, 'hapusLibur'])->name('pengaturan.libur.hapus');

        Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender');
        Route::post('/kalender', [KalenderController::class, 'simpan'])->name('kalender.simpan');
    });
});