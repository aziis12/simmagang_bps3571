<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $saring = $request->query('saring', 'aktif');

        $daftar = Pengajuan::with(['user.profil', 'absensi', 'logbook'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->when($saring === 'aktif', fn ($query) => $query->whereDate('tanggal_selesai', '>=', today()))
            ->when($saring === 'selesai', fn ($query) => $query->whereDate('tanggal_selesai', '<', today()))
            ->get();

        return view('admin.rekap.index', compact('daftar', 'saring'));
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $rekap = collect($pengajuan->rekapAbsensi());
        $absensi = $rekap->pluck('absen')->filter();
        $logbook = $pengajuan->logbook->keyBy(fn ($item) => $item->tanggal->toDateString());

        $jumlahAbsenGps = $absensi->whereNotNull('jam_masuk')->count();
        $jumlahDitandai = $absensi->filter(fn ($absen) => $absen->daftarTanda())->count();
        $pola = $absensi->flatMap(fn ($absen) => $absen->daftarTanda())->countBy()->sortDesc();
        $alasan = $absensi->flatMap(fn ($absen) => [$absen->alasan_masuk, $absen->alasan_pulang])->filter()->countBy()->sortDesc();

        $tanpaPulang = $absensi
            ->filter(fn ($absen) => $absen->jam_masuk && ! $absen->jam_pulang && $absen->tanggal->lt(today()))
            ->count();

        return view('admin.rekap.show', compact(
            'pengajuan', 'rekap', 'logbook', 'jumlahAbsenGps', 'jumlahDitandai', 'pola', 'alasan', 'tanpaPulang'
        ));
    }
}