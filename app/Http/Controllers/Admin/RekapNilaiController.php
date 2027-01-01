<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RekapNilaiController extends Controller
{
    public function index(Request $request, string $bulan)
    {
        $bulan = Carbon::createFromFormat('!Y-m', $bulan);
        $namaBulan = $bulan->copy()->locale('id')->translatedFormat('F Y');

        // Halaman pratinjau, sama seperti rekap presensi dan logbook.
        if ($request->boolean('pratinjau')) {
            return view('admin.pratinjau', [
                'judul' => 'Pratinjau Rekap Nilai '.$namaBulan,
                'tautan' => ['Rekap Nilai' => $request->fullUrlWithQuery(['pratinjau' => null, 'dokumen' => 1])],
                'kembali' => route('admin.penilaian', ['bulan' => $bulan->format('Y-m')]),
                'unduh' => $request->url(),
                'tombol' => 'Unduh PDF',
            ]);
        }

        $peserta = Pengajuan::pesertaBulan($bulan)
            ->load(['user.profil', 'pembimbing', 'penilaian'])
            ->map(fn ($item) => [
                'nama' => $item->user->name,
                'nim' => $item->user->profil?->nim,
                'universitas' => $item->user->profil?->universitas,
                'pembimbing' => $item->pembimbing?->nama,
                'ringkasan' => $item->ringkasanLogbook($bulan),
                'penilaian' => $item->penilaian->firstWhere('bulan', $bulan->format('Y-m')),
            ]);

        $data = compact('bulan', 'peserta');

        if ($request->query('dokumen')) {
            return view('pdf.rekap-nilai', $data);
        }

        $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
        $dompdf->loadHtml(view('pdf.rekap-nilai', $data)->render());
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="REKAP NILAI '.Str::upper($namaBulan).'.pdf"',
        ]);
    }
}