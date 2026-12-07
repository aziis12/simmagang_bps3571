<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
use App\Models\UnitKerja;

class BerandaController extends Controller
{
    public function index()
    {
        $bidang = UnitKerja::where('aktif', true)->orderBy('nama')->get();
        $periode = PeriodeMagang::where('aktif', true)->first();

        $pesertaAktif = Pengajuan::where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->count();

        return view('beranda', compact('bidang', 'periode', 'pesertaAktif'));
    }
}