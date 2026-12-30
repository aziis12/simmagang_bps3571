<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        $bulan = $request->query('bulan')
            ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
            : today()->startOfMonth();

        $daftar = Pengajuan::pesertaBulan($bulan)->map(fn ($item) => (object) [
            'pengajuan' => $item,
            'ringkasan' => $item->ringkasanLogbook($bulan),
            'nilai' => $item->penilaian->firstWhere('bulan', $bulan->format('Y-m'))?->nilai,
        ]);

        return view('admin.logbook', compact('daftar', 'bulan'));
    }

    public function show(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $bulanAwal = $pengajuan->tanggal_mulai->copy()->startOfMonth();
        $bulanAkhir = $pengajuan->tanggal_selesai->copy()->startOfMonth()->min(today()->copy()->startOfMonth());
        $pilihanBulan = $request->query('bulan');
        $bulan = $pilihanBulan
            ? Carbon::createFromFormat('!Y-m', $pilihanBulan)->startOfMonth()
            : $bulanAkhir->copy();

        if ($bulan->lt($bulanAwal)) {
            $bulan = $bulanAwal->copy();
        }

        if ($bulan->gt($bulanAkhir)) {
            $bulan = $bulanAkhir->copy();
        }

        $pengajuan->load(['user.profil', 'absensi', 'logbook.pegawai', 'penilaian.pegawai']);

        $ringkasan = $pengajuan->ringkasanLogbook($bulan);
        $logbook = $pengajuan->logbookBulan($bulan);

        $kelompok = $logbook
            ->groupBy(fn ($item) => $item->tanggal->copy()->startOfWeek()->toDateString())
            ->map(function ($isi, $awalTeks) {
                $awal = Carbon::createFromFormat('!Y-m-d', $awalTeks);

                return (object) [
                    'awal' => $awal,
                    'akhir' => $awal->copy()->addDays(4),
                    'jumlah' => $isi->count(),
                    'hari' => $isi->groupBy(fn ($item) => $item->tanggal->toDateString()),
                ];
            })
            ->sortKeysDesc()
            ->values();

        return view('admin.logbook-peserta', compact(
            'pengajuan',
            'kelompok',
            'bulan',
            'bulanAwal',
            'bulanAkhir',
            'ringkasan'
        ));
    }
}