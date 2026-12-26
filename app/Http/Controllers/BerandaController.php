<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\PeriodeMagang;

class BerandaController extends Controller
{
    public function index()
    {
        Pengajuan::hanguskanLewatBatas();

        $periode = PeriodeMagang::where('aktif', true)->first();

        $pesertaAktif = Pengajuan::where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->count();

        return view('beranda', compact('periode', 'pesertaAktif'));
    }
}