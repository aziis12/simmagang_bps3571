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
        $baris = Pengajuan::with(['user.profil', 'logbook'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->get()
            ->sortBy(fn ($item) => $item->user->name)
            ->values()
            ->map(fn ($item) => (object) [
                'pengajuan' => $item,
                'total' => $item->logbook->count(),
            ]);

        return view('admin.logbook', ['daftar' => $baris]);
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

        $pengajuan->load(['user.profil', 'absensi', 'logbook']);

        $logbookBulan = $pengajuan->logbook
            ->filter(fn ($item) => $item->tanggal->isSameMonth($bulan));

        $jumlah = $logbookBulan->count();

        $logbook = $pengajuan->logbook()
            ->whereBetween('tanggal', [
                $bulan->copy()->startOfMonth()->toDateString(),
                $bulan->copy()->endOfMonth()->toDateString(),
            ])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $kelompok = $logbook
            ->groupBy(fn ($item) => $item->tanggal->copy()->startOfWeek()->toDateString())
            ->map(function ($isi, $awalTeks) {
                $awal = Carbon::createFromFormat('!Y-m-d', $awalTeks);

                return (object) [
                    'awal' => $awal,
                    'akhir' => $awal->copy()->addDays(4),
                    'isi' => $isi->sortBy('tanggal')->values(),
                ];
            })
            ->values();

        return view('admin.logbook-peserta', compact(
            'pengajuan',
            'kelompok',
            'bulan',
            'bulanAwal',
            'bulanAkhir',
            'jumlah'
        ));
    }
}