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

/**
 * Semua laporan punya 3 mode:
 * - tanpa parameter  : unduh file
 * - ?pratinjau=1     : halaman pratinjau (ada tombol unduh)
 * - ?dokumen=...     : isi laporan dalam HTML, ditampilkan di dalam pratinjau
 */
class LaporanController extends Controller
{
    /** Satu ZIP berisi folder "REKAP {BULAN TAHUN}" dengan 2 PDF. */
    public function rekapBulanan(Request $request, string $bulan)
    {
        $tanggal = Carbon::createFromFormat('!Y-m', $bulan);
        $dokumen = [
            'harian' => ['Presensi Harian', 'pdf.presensi-bulanan'],
            'kehadiran' => ['Rekap Kehadiran', 'pdf.rekap-bulanan'],
        ];

        if ($request->boolean('pratinjau')) {
            return $this->pratinjau(
                $request,
                'Pratinjau Rekap Presensi '.$tanggal->copy()->locale('id')->translatedFormat('F Y'),
                array_map(fn ($d) => $d[0], $dokumen),
                route('admin.absensi', ['tanggal' => $tanggal->toDateString()]),
                'Unduh ZIP (2 PDF)',
            );
        }

        $data = $this->dataBulanan($bulan);

        if ($pilih = $request->query('dokumen')) {
            abort_unless(isset($dokumen[$pilih]), 404);

            return view($dokumen[$pilih][1], $data);
        }

        return $this->zip('REKAP '.$this->namaBulan($data['bulan']), [
            'Presensi Harian.pdf' => ['pdf.presensi-bulanan', $data],
            'Rekap Kehadiran.pdf' => ['pdf.rekap-bulanan', $data],
        ]);
    }

    /** Satu PDF rekap logbook: matriks jam kerja seluruh peserta. */
    public function rekapLogbook(Request $request, string $bulan)
    {
        $bulan = Carbon::createFromFormat('!Y-m', $bulan);

        if ($request->boolean('pratinjau')) {
            return $this->pratinjau(
                $request,
                'Pratinjau Rekap Logbook '.$bulan->copy()->locale('id')->translatedFormat('F Y'),
                ['rekap' => 'Rekap Logbook'],
                route('admin.logbook', ['bulan' => $bulan->format('Y-m')]),
                'Unduh PDF',
            );
        }

        $hari = $this->hariBulan($bulan);

        $peserta = Pengajuan::pesertaBulan($bulan)->map(fn ($pengajuan) => [
            'nama' => $pengajuan->user->name,
            'nim' => $pengajuan->user->profil?->nim,
        ] + $pengajuan->ringkasanLogbook($bulan));

        $data = compact('bulan', 'hari', 'peserta');

        if ($request->query('dokumen')) {
            return view('pdf.rekap-logbook', $data);
        }

        return response($this->buatPdf('pdf.rekap-logbook', $data, 'landscape'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="REKAP LOGBOOK '.$this->namaBulan($bulan).'.pdf"',
        ]);
    }

    public function absensi(Request $request, string $bulan, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $bulan = Carbon::createFromFormat('!Y-m', $bulan);

        if ($request->boolean('pratinjau')) {
            return $this->pratinjau(
                $request,
                'Pratinjau Presensi '.$pengajuan->user->name,
                ['presensi' => 'Presensi'],
                route('admin.absensi.peserta', [$pengajuan, 'bulan' => $bulan->format('Y-m')]),
                'Unduh PDF',
            );
        }

        $pengajuan->load(['user.profil', 'absensi']);
        $data = compact('bulan', 'pengajuan');

        if ($request->query('dokumen')) {
            return view('pdf.absensi-peserta', $data);
        }

        return $this->pdf(
            'pdf.absensi-peserta',
            $data,
            'absensi-'.Str::slug($pengajuan->user->name).'-'.$bulan->format('Y-m').'.pdf'
        );
    }

    public function logbook(Request $request, Pengajuan $pengajuan)
    {
        $input = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $bulan = Carbon::createFromFormat('!Y-m', $input['bulan'])->startOfMonth();

        if ($request->boolean('pratinjau')) {
            return $this->pratinjau(
                $request,
                'Pratinjau Logbook '.$pengajuan->user->name,
                ['logbook' => 'Logbook'],
                route('admin.logbook.peserta', [$pengajuan, 'bulan' => $bulan->format('Y-m')]),
                'Unduh PDF',
            );
        }

        $pengajuan->load(['user.profil', 'logbook.pegawai', 'penilaian']);
        $logbook = $pengajuan->logbookBulan($bulan);
        $data = compact('bulan', 'pengajuan', 'logbook');

        if ($request->query('dokumen')) {
            return view('pdf.logbook-peserta', $data);
        }

        return $this->pdf(
            'pdf.logbook-peserta',
            $data,
            'logbook-'.Str::slug($pengajuan->user->name).'-'.$bulan->format('Y-m').'.pdf'
        );
    }

    private function pratinjau(Request $request, string $judul, array $dokumen, string $kembali, string $tombol)
    {
        $tautan = [];

        foreach ($dokumen as $kunci => $label) {
            $tautan[$label] = $request->fullUrlWithQuery(['pratinjau' => null, 'dokumen' => $kunci]);
        }

        $unduh = $request->fullUrlWithoutQuery(['pratinjau', 'dokumen']);

        return view('admin.pratinjau', compact('judul', 'tautan', 'kembali', 'unduh', 'tombol'));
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