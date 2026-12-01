<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();

        $menunggu = Pengajuan::whereIn('status', ['diajukan', 'diproses'])->count();

        $aktif = Pengajuan::where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->count();

        $mahasiswaBaru = User::with('profil')
            ->where('role', 'mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('jumlahMahasiswa', 'menunggu', 'aktif', 'mahasiswaBaru'));
    }
}