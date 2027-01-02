<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenilaianAkhirController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['arsip' => ['nullable', 'boolean']]);
        $arsip = $request->boolean('arsip');
        $periodePilihan = PeriodeMagang::whereHas('pengajuan', fn ($query) => $query->where('status', 'diterima'))
            ->orderByDesc('id')
            ->get();
        $nilaiPeriode = array_merge(
            ['semua'],
            $periodePilihan->map(fn (PeriodeMagang $periode) => (string) $periode->id)->all(),
        );
        $data = $request->validate([
            'periode' => ['nullable', Rule::in($nilaiPeriode)],
        ]);
        $periodeId = $data['periode'] ?? 'semua';

        $daftar = Pengajuan::with(['user.profil', 'pembimbing', 'periode'])
            ->where('status', 'diterima')
            ->when(
                $arsip,
                fn ($query) => $query->whereDate('tanggal_selesai', '<', today()),
                fn ($query) => $query->whereDate('tanggal_selesai', '>=', today())
            )
            ->when($periodeId !== 'semua', fn ($query) => $query->where('periode_magang_id', $periodeId))
            ->orderByDesc('tanggal_selesai')
            ->get();
        $tersedia = $daftar->filter(fn (Pengajuan $pengajuan) => $pengajuan->file_nilai_akhir)->count();

        return view('admin.penilaian-akhir', [
            'daftar' => $daftar,
            'periodePilihan' => $periodePilihan,
            'periodeId' => $periodeId,
            'jumlahTersedia' => $tersedia,
            'jumlahBelum' => $daftar->count() - $tersedia,
            'arsip' => $arsip,
        ]);
    }
}
