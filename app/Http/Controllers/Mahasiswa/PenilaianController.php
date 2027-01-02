<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Services\RekapPenilaianMagang;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $pengajuan = $request->user()->pengajuan()
            ->where('status', 'diterima')
            ->with(['user.profil', 'penilaian', 'periode'])
            ->latest('id')
            ->first();

        abort_unless($pengajuan, 403, 'Penilaian aktif setelah pengajuanmu diterima.');

        ['bulanList' => $bulanList, 'peserta' => $peserta] = app(RekapPenilaianMagang::class)->susun(collect([$pengajuan]));
        $periode = $pengajuan->periode;

        if ($request->boolean('unduh')) {
            abort_unless($periode, 404, 'Tidak ada periode magang untuk diunduh.');

            $mahasiswa = $request->user();
            $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
            $dompdf->loadHtml(view('pdf.rekap-penilaian-pembimbing', compact('periode', 'bulanList', 'peserta', 'mahasiswa'))->render());
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="REKAP PENILAIAN '.Str::slug($mahasiswa->name.' '.$periode->nama, ' ').'.pdf"',
            ]);
        }

        return view('pembimbing.penilaian', [
            'layout' => 'layouts.mahasiswa',
            'judul' => 'Penilaian logbook',
            'subjudul' => $periode?->nama ?? 'Rekap penilaian magangmu',
            'periode' => $periode,
            'periodePilihan' => collect([$periode])->filter()->values(),
            'bulanList' => $bulanList,
            'peserta' => $peserta,
            'mode' => 'mahasiswa',
            'bacaSaja' => true,
            'bisaUnduh' => true,
            'routePenilaian' => 'mahasiswa.penilaian',
        ]);
    }
}
