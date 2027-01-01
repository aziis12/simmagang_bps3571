<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $item = $request->user()->pengajuan()->where('status', 'diterima')->latest('id')->first();

        abort_unless($item, 403, 'Penilaian aktif setelah pengajuanmu diterima.');

        $item->load(['absensi', 'logbook', 'penilaian.pegawai', 'pembimbing']);

        // Bulan terbaru di baris paling atas.
        $daftar = collect($item->daftarBulan())->reverse()->map(function ($teks) use ($item) {
            $bulan = Carbon::createFromFormat('!Y-m', $teks);

            return (object) [
                'bulan' => $bulan,
                'ringkasan' => $item->ringkasanLogbook($bulan),
                'penilaian' => $item->penilaian->firstWhere('bulan', $teks),
            ];
        });

        $sudah = $daftar->whereNotNull('penilaian');
        $rata = $sudah->isEmpty() ? '-' : round($sudah->avg(fn ($baris) => $baris->penilaian->nilai));

        return view('mahasiswa.penilaian', compact('item', 'daftar', 'sudah', 'rata'));
    }
}