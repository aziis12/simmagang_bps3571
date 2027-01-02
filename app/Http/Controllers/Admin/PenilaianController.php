<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Services\RekapPenilaianMagang;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'periode' => ['nullable', 'integer'],
            'arsip' => ['nullable', 'boolean'],
        ]);
        $arsip = $request->boolean('arsip');

        $daftarPengajuan = Pengajuan::with(['user.profil', 'penilaian', 'periode'])
            ->where('status', 'diterima')
            ->get();
        $daftarPengajuan = $daftarPengajuan
            ->filter(fn ($item) => $item->selesai() === $arsip)
            ->values();
        $periodePilihan = $daftarPengajuan
            ->pluck('periode')
            ->filter()
            ->unique('id')
            ->sortByDesc('id')
            ->values();

        $periodeId = $request->filled('periode') ? (int) $request->query('periode') : null;
        $periodeAktif = $daftarPengajuan
            ->filter(fn ($item) => $item->tanggal_mulai->lte(today()) && $item->tanggal_selesai->gte(today()))
            ->sortByDesc(fn ($item) => $item->tanggal_mulai->timestamp)
            ->first()?->periode_magang_id;
        $periodeId ??= $periodeAktif ?? $periodePilihan->first()?->id;

        if (! $periodePilihan->contains(fn ($item) => (int) $item->id === (int) $periodeId)) {
            $periodeId = $periodeAktif ?? $periodePilihan->first()?->id;
        }

        $periode = $periodePilihan->firstWhere('id', $periodeId);
        $pesertaPengajuan = $daftarPengajuan
            ->filter(fn ($item) => (int) $item->periode_magang_id === (int) $periodeId)
            ->values();
        ['bulanList' => $bulanList, 'peserta' => $peserta] = app(RekapPenilaianMagang::class)->susun($pesertaPengajuan);

        if ($request->boolean('unduh')) {
            abort_unless($periode, 404, 'Tidak ada periode magang untuk diunduh.');

            $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
            $dompdf->loadHtml(view('pdf.rekap-penilaian-pembimbing', compact('periode', 'bulanList', 'peserta'))->render());
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="REKAP PENILAIAN '.Str::slug($periode->nama, ' ').'.pdf"',
            ]);
        }

        return view('pembimbing.penilaian', [
            'layout' => 'layouts.admin',
            'judul' => 'Penilaian logbook',
            'subjudul' => $periode?->nama ?? 'Rekap penilaian seluruh mahasiswa',
            'periode' => $periode,
            'periodePilihan' => $periodePilihan,
            'bulanList' => $bulanList,
            'peserta' => $peserta,
            'mode' => 'admin',
            'bacaSaja' => true,
            'bisaUnduh' => true,
            'routePenilaian' => 'admin.penilaian',
            'arsip' => $arsip,
        ]);
    }
}
