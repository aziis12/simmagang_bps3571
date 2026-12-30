<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
use App\Models\Situs;
use Illuminate\Support\Facades\Storage;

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

    /** Buka file panduan (PDF atau gambar) langsung di browser. */
    public function panduan()
    {
        $path = Situs::panduan();

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        $nama = 'Panduan-SIMMAGANG.'.pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('public')->response($path, $nama);
    }
}