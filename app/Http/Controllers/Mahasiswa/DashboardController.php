<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pengajuan = $user->pengajuan()->latest()->first();
        $periode = PeriodeMagang::where('aktif', true)->first();

        $perbaikan = $user->magangDimulai()?->logbook()->where('status', 'perbaikan')->count();

        return view('mahasiswa.dashboard', compact('user', 'pengajuan', 'perbaikan', 'periode'));
    }
}