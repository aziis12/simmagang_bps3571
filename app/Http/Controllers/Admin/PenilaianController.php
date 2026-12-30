<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $bulan = $request->query('bulan')
            ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
            : today()->startOfMonth();

        $daftar = Pengajuan::pesertaBulan($bulan)
            ->load(['pembimbing', 'penilaian.pegawai'])
            ->map(fn ($item) => (object) [
                'pengajuan' => $item,
                'ringkasan' => $item->ringkasanLogbook($bulan),
                'penilaian' => $item->penilaian->firstWhere('bulan', $bulan->format('Y-m')),
            ]);

        $sudah = $daftar->whereNotNull('penilaian');
        $rata = $sudah->isEmpty() ? '-' : round($sudah->avg(fn ($item) => $item->penilaian->nilai));

        return view('admin.penilaian', compact('bulan', 'daftar', 'sudah', 'rata'));
    }
}