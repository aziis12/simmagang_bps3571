<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    public function semua(string $bulan)
    {
        $bulan = Carbon::createFromFormat('!Y-m', $bulan);
        $peserta = Pengajuan::pesertaBulan($bulan);

        return $this->pdf(
            'pdf.laporan-semua',
            compact('bulan', 'peserta'),
            'rekap-magang-'.$bulan->format('Y-m').'.pdf'
        );
    }

    public function satu(string $bulan, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $bulan = Carbon::createFromFormat('!Y-m', $bulan);
        $pengajuan->load(['user.profil', 'absensi', 'logbook']);

        return $this->pdf(
            'pdf.laporan-peserta',
            compact('bulan', 'pengajuan'),
            'laporan-'.Str::slug($pengajuan->user->name).'-'.$bulan->format('Y-m').'.pdf'
        );
    }

    private function pdf(string $tampilan, array $data, string $nama)
    {
        $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
        $dompdf->loadHtml(view($tampilan, $data)->render());
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }
}