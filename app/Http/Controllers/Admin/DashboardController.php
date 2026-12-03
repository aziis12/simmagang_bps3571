<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\Pengajuan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();

        $menunggu = Pengajuan::whereIn('status', ['diajukan', 'diproses'])->count();

        $peserta = Pengajuan::with(['absensi' => fn ($query) => $query->whereDate('tanggal', today())])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->get();

        $aktif = $peserta->count();

        $hariKerja = Absensi::hariKerja(today());
        $hariIni = $peserta->countBy(fn ($item) => $item->absensi->first()?->status ?? 'belum');
        $terlambat = $peserta
            ->filter(fn ($item) => $item->absensi->first()?->status === 'hadir'
                && $item->absensi->first()?->status_masuk === 'terlambat')
            ->count();

        $logbookMenunggu = Logbook::where('status', 'menunggu')->count();
        $absenDitandai = Absensi::ditandai()->whereNull('tinjauan')->count();

        $mahasiswaBaru = User::with('profil')
            ->where('role', 'mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahMahasiswa', 'menunggu', 'aktif', 'hariKerja', 'hariIni', 'terlambat',
            'logbookMenunggu', 'absenDitandai', 'mahasiswaBaru'
        ));
    }
}