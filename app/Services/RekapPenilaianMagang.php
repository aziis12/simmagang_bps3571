<?php

namespace App\Services;

use App\Models\Pengajuan;
use Illuminate\Support\Collection;

class RekapPenilaianMagang
{
    public function susun(Collection $daftarPengajuan): array
    {
        $daftarPengajuan = $daftarPengajuan
            ->sortBy(fn (Pengajuan $pengajuan) => $pengajuan->user->name)
            ->values();
        $bulanList = collect();

        if ($daftarPengajuan->isNotEmpty()) {
            $awal = $daftarPengajuan->min('tanggal_mulai')->copy()->startOfMonth();
            $akhir = $daftarPengajuan->max('tanggal_selesai')->copy()->startOfMonth();

            for ($tanggal = $awal->copy(); $tanggal->lte($akhir); $tanggal->addMonth()) {
                $bulanList->push([
                    'teks' => $tanggal->format('Y-m'),
                    'nama' => $tanggal->copy()->locale('id')->translatedFormat('M Y'),
                    'tanggal' => $tanggal->copy(),
                ]);
            }
        }

        $peserta = $daftarPengajuan
            ->map(function (Pengajuan $pengajuan) use ($bulanList) {
                $bulanPeserta = [];

                foreach ($bulanList as $periodeBulan) {
                    $bulan = $periodeBulan['tanggal'];
                    $dalamPeriode = $pengajuan->tanggal_mulai->lte($bulan->copy()->endOfMonth())
                        && $pengajuan->tanggal_selesai->gte($bulan);
                    $penilaian = $pengajuan->penilaian->firstWhere('bulan', $periodeBulan['teks']);

                    $bulanPeserta[$periodeBulan['teks']] = [
                        'nilai' => $dalamPeriode ? $penilaian?->nilai : null,
                        'status' => ! $dalamPeriode
                            ? 'di_luar_periode'
                            : ($pengajuan->tanggal_mulai->gt(today())
                                ? 'belum_mulai'
                                : ($penilaian ? 'dinilai' : ($pengajuan->bisaDinilai($bulan) ? 'belum' : 'mendatang'))),
                    ];
                }

                return [
                    'pengajuan' => $pengajuan,
                    'nama' => $pengajuan->user->name,
                    'universitas' => $pengajuan->user->profil?->universitas,
                    'mulai' => $pengajuan->tanggal_mulai,
                    'selesai' => $pengajuan->tanggal_selesai,
                    'bulan' => $bulanPeserta,
                    'dapat_dibuka' => $pengajuan->tanggal_mulai->lte(today()),
                ];
            })
            ->values();

        return compact('bulanList', 'peserta');
    }
}
