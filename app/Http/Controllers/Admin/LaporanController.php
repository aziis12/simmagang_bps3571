<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use ZipArchive;

class LaporanController extends Controller
{
    /** Satu ZIP berisi folder "REKAP {BULAN TAHUN}" dengan 2 PDF. */
    public function rekapBulanan(string $bulan)
    {
        $data = $this->dataBulanan($bulan);

        return $this->zip('REKAP '.$this->namaBulan($data['bulan']), [
            'Presensi Harian.pdf' => ['pdf.presensi-bulanan', $data],
            'Rekap Kehadiran.pdf' => ['pdf.rekap-bulanan', $data],
        ]);
    }

    /** Satu PDF rekap logbook: matriks berwarna seluruh peserta. */
    public function rekapLogbook(string $bulan)
    {
        $bulan = Carbon::createFromFormat('!Y-m', $bulan);
        $hari = $this->hariBulan($bulan);

        $peserta = Pengajuan::pesertaBulan($bulan)->map(fn ($pengajuan) => [
            'nama' => $pengajuan->user->name,
            'nim' => $pengajuan->user->profil?->nim,
        ] + $pengajuan->ringkasanLogbook($bulan));

        $data = compact('bulan', 'hari', 'peserta');

        return response($this->buatPdf('pdf.rekap-logbook', $data, 'landscape'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="REKAP LOGBOOK '.$this->namaBulan($bulan).'.pdf"',
        ]);
    }

    private function namaBulan(Carbon $bulan): string
    {
        return Str::upper($bulan->copy()->locale('id')->translatedFormat('F Y'));
    }

    private function zip(string $folder, array $berkas)
    {
        abort_unless(class_exists(ZipArchive::class), 500, 'Aktifkan ekstensi PHP Zip.');

        $temp = tempnam(sys_get_temp_dir(), 'rekap');
        $zip = new ZipArchive;

        abort_unless($zip->open($temp, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500, 'Tidak dapat membuat file ZIP.');

        foreach ($berkas as $nama => [$tampilan, $data]) {
            $zip->addFromString($folder.'/'.$nama, $this->buatPdf($tampilan, $data, 'landscape'));
        }

        $zip->close();

        return response()->download($temp, $folder.'.zip')->deleteFileAfterSend(true);
    }

    /** Header tanggal: S = Sabtu, M = Minggu, L = libur. */
    private function hariBulan(Carbon $bulan): array
    {
        $hari = [];

        for ($tanggal = $bulan->copy(); $tanggal->month === $bulan->month; $tanggal->addDay()) {
            $kode = '';

            if (! Absensi::hariKerja($tanggal)) {
                $kode = $tanggal->isSaturday() ? 'S' : ($tanggal->isSunday() ? 'M' : 'L');
            }

            $hari[$tanggal->toDateString()] = ['nomor' => $tanggal->format('d'), 'kode' => $kode];
        }

        return $hari;
    }

    private function dataBulanan(string $bulan): array
    {
        $bulan = Carbon::createFromFormat('!Y-m', $bulan);

        $hari = $this->hariBulan($bulan);

        $peserta = Pengajuan::pesertaBulan($bulan)->map(function ($pengajuan) use ($bulan) {
            $rekap = collect($pengajuan->rekapBulan($bulan))
                ->keyBy(fn ($baris) => $baris['tanggal']->toDateString());

            // Hari ini yang belum presensi tidak dihitung.
            $dihitung = $rekap->where('status', '!=', 'belum');

            return [
                'nama' => $pengajuan->user->name,
                'nim' => $pengajuan->user->profil?->nim,
                'rekap' => $rekap,
                'total' => [
                    'HK' => $dihitung->count(),
                    'HD' => $dihitung->where('status', 'hadir')->count(),
                    'TL' => $dihitung->where('masuk', 'terlambat')->count(),
                    'PSW' => $dihitung->where('pulang', 'cepat')->count(),
                    'TAP' => $dihitung->where('pulang', 'tidak_absen')->count(),
                    'SKT' => $dihitung->where('status', 'sakit')->count(),
                    'IZN' => $dihitung->where('status', 'izin')->count(),
                    'A' => $dihitung->where('status', 'alpa')->count(),
                ],
            ];
        });

        return compact('bulan', 'hari', 'peserta');
    }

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

    public function logbook(Request $request, Pengajuan $pengajuan)
    {
        $data = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $pengajuan->load(['user.profil', 'logbook.pegawai', 'penilaian']);
        $bulan = Carbon::createFromFormat('!Y-m', $data['bulan'])->startOfMonth();
        $logbook = $pengajuan->logbookBulan($bulan);

        return $this->pdf(
            'pdf.logbook-peserta',
            compact('bulan', 'pengajuan', 'logbook'),
            'logbook-'.Str::slug($pengajuan->user->name).'-'.$bulan->format('Y-m').'.pdf'
        );
    }

    private function pdf(string $tampilan, array $data, string $nama)
    {
        return response($this->buatPdf($tampilan, $data), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }

    private function buatPdf(string $tampilan, array $data, string $arah = 'portrait'): string
    {
        $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
        $dompdf->loadHtml(view($tampilan, $data)->render());
        $dompdf->setPaper('A4', $arah);
        $dompdf->render();

        return $dompdf->output();
    }
}