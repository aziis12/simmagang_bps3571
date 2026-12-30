<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $item = $request->user()->pengajuan()->where('status', 'diterima')->latest('id')->first();

        abort_unless($item, 403, 'Penilaian aktif setelah pengajuanmu diterima.');

        $item->load(['absensi', 'logbook', 'penilaian.pegawai', 'pembimbing']);

        $pilihan = $item->daftarBulan();
        $bulan = $penilaian = $ringkasan = null;

        // Magang yang belum dimulai belum punya bulan, tapi rubrik sudah bisa diunggah.
        if ($pilihan) {
            $teks = in_array($request->query('bulan'), $pilihan) ? $request->query('bulan') : end($pilihan);
            $bulan = Carbon::createFromFormat('!Y-m', $teks);
            $penilaian = $item->penilaian->firstWhere('bulan', $teks);
            $ringkasan = $item->ringkasanLogbook($bulan);
        }

        return view('mahasiswa.penilaian', compact('item', 'pilihan', 'bulan', 'penilaian', 'ringkasan'));
    }
}