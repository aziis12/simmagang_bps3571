<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    public function absensi(string $bulan, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $bulan = Carbon::createFromFormat('!Y-m', $bulan);
        $pengajuan->load(['user.profil', 'absensi']);

        return $this->pdf(
            'pdf.absensi-peserta',
            compact('bulan', 'pengajuan'),
            'absensi-'.Str::slug($pengajuan->user->name).'-'.$bulan->format('Y-m').'.pdf'
        );
    }

    public function logbook(\Illuminate\Http\Request $request, Pengajuan $pengajuan)
    {
        $data = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $pengajuan->load(['user.profil', 'logbook']);
        $bulan = Carbon::createFromFormat('!Y-m', $data['bulan'])->startOfMonth();

        $logbook = $pengajuan->logbook()
            ->whereBetween('tanggal', [
                $bulan->copy()->startOfMonth()->toDateString(),
                $bulan->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('tanggal')
            ->get();

        $nama = 'logbook-'.Str::slug($pengajuan->user->name);
        $nama .= '-'.$bulan->format('Y-m');
        $nama .= '.pdf';

        return $this->pdf(
            'pdf.logbook-peserta',
            compact('bulan', 'pengajuan', 'logbook'),
            $nama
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