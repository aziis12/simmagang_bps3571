<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pengajuan = $user->pengajuan()->latest('id')->first();
        $magang = $user->magangAktif();
        $dimulai = $user->magangDimulai();

        $tahap = match (true) {
            ! $pengajuan => 'belum',
            in_array($pengajuan->status, ['diajukan', 'diproses']) => 'diproses',
            $pengajuan->status === 'ditolak' => 'ditolak',
            $pengajuan->selesai() => 'selesai',
            $pengajuan->tanggal_mulai->gt(today()) => 'menunggu',
            default => 'aktif',
        };

        $hariKeMulai = $tahap === 'menunggu' ? (int) today()->diffInDays($pengajuan->tanggal_mulai) : 0;

        $perbaikan = $dimulai?->logbook()->where('status', 'perbaikan')->count() ?? 0;

        $hariKerja = Absensi::hariKerja(today());
        $absen = $magang?->absensi()->whereDate('tanggal', today())->first();
        $logbook = $magang?->logbook()->whereDate('tanggal', today())->first();
        $bukaLogbook = $magang ? substr($magang->periode->buka_logbook, 0, 5) : null;

        $rekap = $dimulai ? collect($dimulai->rekapAbsensi()) : collect();

        $ringkasan = [
            'hadir' => $rekap->where('status', 'hadir')->count(),
            'terlambat' => $rekap->where('masuk', 'terlambat')->count(),
            'izin' => $rekap->whereIn('status', ['sakit', 'izin'])->count(),
            'alpa' => $rekap->where('status', 'alpa')->count(),
        ];

        $progres = null;

        if ($dimulai && in_array($tahap, ['aktif', 'selesai'])) {
            $total = max((int) $dimulai->tanggal_mulai->diffInDays($dimulai->tanggal_selesai) + 1, 1);
            $lewat = min(max((int) $dimulai->tanggal_mulai->diffInDays(today()) + 1, 0), $total);

            $progres = [
                'total' => $total,
                'lewat' => $lewat,
                'persen' => (int) round($lewat / $total * 100),
                'sisa' => max((int) today()->diffInDays($dimulai->tanggal_selesai), 0),
            ];
        }

        return view('mahasiswa.dashboard', compact(
            'user', 'pengajuan', 'tahap', 'hariKeMulai', 'perbaikan', 'hariKerja',
            'absen', 'logbook', 'bukaLogbook', 'ringkasan', 'progres', 'dimulai'
        ));
    }
}