<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensi;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbook;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuan;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\TinjauanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\AbsensiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\LogbookController;
use App\Http\Controllers\Mahasiswa\PengajuanController;
use App\Http\Controllers\Mahasiswa\PersetujuanController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PushController;
use App\Http\Middleware\CekPersetujuan;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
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

    Route::post('/push/langganan', [PushController::class, 'simpan'])->name('push.simpan');
    Route::post('/push/uji', [PushController::class, 'uji'])->name('push.uji');

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [MahasiswaDashboard::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/buat', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
        Route::put('/pengajuan/{pengajuan}', [PengajuanController::class, 'update'])->name('pengajuan.update');
        Route::get('/pengajuan/{pengajuan}/berkas/{jenis}', [PengajuanController::class, 'berkas'])->name('pengajuan.berkas')->whereIn('jenis', ['surat', 'cv']);
        Route::get('/pengajuan/{pengajuan}/loa', [PengajuanController::class, 'loa'])->name('pengajuan.loa');

        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
        Route::post('/absensi/masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk')->middleware(CekPersetujuan::class);
        Route::post('/absensi/pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang')->middleware(CekPersetujuan::class);
        Route::post('/absensi/izin', [AbsensiController::class, 'izin'])->name('absensi.izin');
        Route::post('/absensi/pulang-cepat', [AbsensiController::class, 'pulangCepat'])->name('absensi.pulang-cepat');

        Route::post('/persetujuan', [PersetujuanController::class, 'store'])->name('persetujuan.simpan');
        Route::delete('/persetujuan', [PersetujuanController::class, 'destroy'])->name('persetujuan.tarik');

        Route::get('/logbook', [LogbookController::class, 'index'])->name('logbook');
        Route::post('/logbook', [LogbookController::class, 'simpan'])->name('logbook.simpan');
        Route::put('/logbook/{logbook}', [LogbookController::class, 'perbaiki'])->name('logbook.perbaiki');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::get('/pengajuan', [AdminPengajuan::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [AdminPengajuan::class, 'show'])->name('pengajuan.show');
        Route::put('/pengajuan/{pengajuan}', [AdminPengajuan::class, 'update'])->name('pengajuan.update');
        Route::get('/pengajuan/{pengajuan}/berkas/{jenis}', [AdminPengajuan::class, 'berkas'])->name('pengajuan.berkas')->whereIn('jenis', ['surat', 'cv']);
        Route::get('/pengajuan/{pengajuan}/loa', [AdminPengajuan::class, 'loa'])->name('pengajuan.loa');

        Route::get('/absensi', [AdminAbsensi::class, 'index'])->name('absensi');
        Route::put('/absensi/{absensi}/tolak', [AdminAbsensi::class, 'tolak'])->name('absensi.tolak');
        Route::put('/absensi/{absensi}/batal', [AdminAbsensi::class, 'batal'])->name('absensi.batal');
        Route::get('/absensi/{absensi}/bukti', [AdminAbsensi::class, 'bukti'])->name('absensi.bukti');

        Route::get('/laporan/{bulan}', [LaporanController::class, 'semua'])->name('laporan.semua')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');
        Route::get('/laporan/{bulan}/{pengajuan}', [LaporanController::class, 'satu'])->name('laporan.satu')->where('bulan', '20\d{2}-(?:0[1-9]|1[0-2])');

        Route::get('/logbook', [AdminLogbook::class, 'index'])->name('logbook');
        Route::put('/logbook/{logbook}/setujui', [AdminLogbook::class, 'setujui'])->name('logbook.setujui');
        Route::put('/logbook/{logbook}/perbaikan', [AdminLogbook::class, 'perbaikan'])->name('logbook.perbaikan');

        Route::get('/tinjauan', [TinjauanController::class, 'index'])->name('tinjauan');
        Route::put('/tinjauan', [TinjauanController::class, 'update'])->name('tinjauan.update');

        Route::get('/bidang', [BidangController::class, 'index'])->name('bidang.index');
        Route::post('/bidang', [BidangController::class, 'store'])->name('bidang.store');
        Route::put('/bidang/{bidang}', [BidangController::class, 'update'])->name('bidang.update');

        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});