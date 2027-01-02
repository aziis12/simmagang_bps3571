<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembimbingController extends Controller
{
    private const SESI = 'pembimbing_id';

    public function index()
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            // Hanya pegawai yang punya anak didik yang muncul di pilihan.
            $pilihan = Pegawai::whereHas('bimbingan', fn ($q) => $q->where('status', 'diterima'))
                ->orderBy('nama')
                ->get();

            return view('pembimbing.dashboard', compact('pembimbing', 'pilihan'));
        }

        $daftar = $this->anakDidik($pembimbing);

        return view('pembimbing.dashboard', compact('pembimbing', 'daftar'));
    }

    public function daftar()
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $daftar = $this->anakDidik($pembimbing);

        return view('pembimbing.daftar', compact('pembimbing', 'daftar'));
    }

    /** Rekap penilaian seluruh anak didik dalam satu periode magang. */
    public function penilaian(Request $request)
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $anakDidik = $pembimbing->bimbingan()
            ->with(['user.profil', 'penilaian', 'periode'])
            ->where('status', 'diterima')
            ->get();
        $periodePilihan = $anakDidik->pluck('periode')->filter()->unique('id')->sortByDesc('id')->values();
        $request->validate(['periode' => ['nullable', 'integer']]);

        $periodeId = $request->filled('periode') ? (int) $request->query('periode') : null;
        $periodeAktif = $anakDidik
            ->filter(fn ($item) => $item->tanggal_mulai->lte(today()) && $item->tanggal_selesai->gte(today()))
            ->sortByDesc(fn ($item) => $item->tanggal_mulai->timestamp)
            ->first()?->periode_magang_id;
        $periodeId ??= $periodeAktif ?? $periodePilihan->first()?->id;

        if (! $periodePilihan->contains(fn ($item) => (int) $item->id === (int) $periodeId)) {
            $periodeId = $periodeAktif ?? $periodePilihan->first()?->id;
        }

        $periode = $periodePilihan->firstWhere('id', $periodeId);
        $pesertaPengajuan = $anakDidik
            ->filter(fn ($item) => (int) $item->periode_magang_id === (int) $periodeId)
            ->sortBy(fn ($item) => $item->user->name)
            ->values();

        $bulanList = collect();

        if ($pesertaPengajuan->isNotEmpty()) {
            $awal = $pesertaPengajuan->min('tanggal_mulai')->copy()->startOfMonth();
            $akhir = $pesertaPengajuan->max('tanggal_selesai')->copy()->startOfMonth();

            for ($tanggal = $awal->copy(); $tanggal->lte($akhir); $tanggal->addMonth()) {
                $bulanList->push([
                    'teks' => $tanggal->format('Y-m'),
                    'nama' => $tanggal->copy()->locale('id')->translatedFormat('M Y'),
                    'tanggal' => $tanggal->copy(),
                ]);
            }
        }

        $peserta = $pesertaPengajuan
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
        if ($request->boolean('unduh')) {
            abort_unless($periode, 404, 'Tidak ada periode magang untuk diunduh.');

            $dompdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
            $dompdf->loadHtml(view('pdf.rekap-penilaian-pembimbing', compact('pembimbing', 'periode', 'bulanList', 'peserta'))->render());
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="REKAP PENILAIAN '.Str::slug($periode?->nama ?? 'periode', ' ').'.pdf"',
            ]);
        }

        return view('pembimbing.penilaian', compact('periode', 'periodePilihan', 'bulanList', 'peserta'));
    }

    /** Backward-compatible link to the former separate recap page. */
    public function rekapPenilaian(Request $request)
    {
        return redirect()->route('pembimbing.penilaian', $request->query());
    }

    /** Form nilai satu peserta. */
    public function penilaianDetail(Request $request, Pengajuan $pengajuan)
    {
        $this->cekBimbingan($pengajuan);
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $url = route('pembimbing.penilaian', ['periode' => $pengajuan->periode_magang_id]);

        if (in_array($request->query('bulan'), $this->bulanPeriode($pengajuan))) {
            $url .= '#mahasiswa-'.$pengajuan->id;
        }

        return redirect($url);
    }

    public function nilaiAkhirDaftar()
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $daftar = $this->anakDidik($pembimbing)->sortBy(fn ($item) => $item->user->name)->values();

        return view('pembimbing.nilai-akhir', compact('daftar'));
    }

    public function nilaiAkhir(Pengajuan $pengajuan)
    {
        $this->cekBimbingan($pengajuan);

        $pengajuan->load(['user.profil']);

        return view('pembimbing.nilai-akhir-peserta', compact('pengajuan'));
    }

    public function pilih(Request $request)
    {
        $data = $request->validate(
            ['pembimbing_id' => 'required|exists:pegawai,id'],
            ['pembimbing_id.required' => 'Pilih nama dulu.']
        );

        session([self::SESI => (int) $data['pembimbing_id']]);

        return redirect()->route('pembimbing.dashboard');
    }

    public function ganti()
    {
        session()->forget(self::SESI);

        return redirect()->route('pembimbing.dashboard');
    }

    /** Logbook satu peserta. */
    public function show(Request $request, Pengajuan $pengajuan)
    {
        return view('pembimbing.peserta', $this->dataPeserta($request, $pengajuan));
    }

    public function nilai(Request $request, Pengajuan $pengajuan)
    {
        $this->cekBimbingan($pengajuan);

        $dataBulan = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        $bulan = Carbon::createFromFormat('!Y-m', $dataBulan['bulan']);

        abort_unless($pengajuan->bisaDinilai($bulan), 403, 'Bulan ini belum bisa dinilai.');

        $kunci = $pengajuan->id.'_'.str_replace('-', '', $dataBulan['bulan']);
        $fieldNilai = 'nilai_'.$kunci;
        $data = $request->validate([
            $fieldNilai => 'required|integer|between:0,100',
        ], [], [
            $fieldNilai => 'nilai',
        ]);

        $penilaian = $pengajuan->penilaian()->updateOrCreate(['bulan' => $dataBulan['bulan']], [
            'pegawai_id' => session(self::SESI),
            'nilai' => $data[$fieldNilai],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['nilai' => $penilaian->nilai]);
        }

        return redirect()->to(route('pembimbing.penilaian', ['periode' => $pengajuan->periode_magang_id]).'#mahasiswa-'.$pengajuan->id)
            ->with('sukses', 'Nilai tersimpan.');
    }

    public function hapusNilai(Request $request, Pengajuan $pengajuan)
    {
        $this->cekBimbingan($pengajuan);

        $data = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);
        $bulan = Carbon::createFromFormat('!Y-m', $data['bulan']);

        abort_unless($pengajuan->bisaDinilai($bulan), 403, 'Bulan ini belum bisa dinilai.');

        $penilaian = $pengajuan->penilaian()->where('bulan', $data['bulan'])->firstOrFail();
        $penilaian->delete();

        if ($request->expectsJson()) {
            return response()->json(['nilai' => null]);
        }

        return redirect()->to(route('pembimbing.penilaian', ['periode' => $pengajuan->periode_magang_id]).'#mahasiswa-'.$pengajuan->id)
            ->with('sukses', 'Nilai bulanan dihapus.');
    }

    private function dataPeserta(Request $request, Pengajuan $pengajuan): array
    {
        $this->cekBimbingan($pengajuan);
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $pilihan = $this->bulanPeriode($pengajuan);
        $bulanIni = today()->format('Y-m');
        $teks = in_array($request->query('bulan'), $pilihan)
            ? $request->query('bulan')
            : (in_array($bulanIni, $pilihan) ? $bulanIni : end($pilihan));
        $bulan = Carbon::createFromFormat('!Y-m', $teks);

        $pengajuan->load(['user.profil', 'absensi', 'logbook.pegawai', 'penilaian']);

        return [
            'pengajuan' => $pengajuan,
            'bulan' => $bulan,
            'pilihan' => $pilihan,
            'ringkasan' => $pengajuan->ringkasanLogbook($bulan),
            'logbook' => $pengajuan->logbookBulan($bulan)->groupBy(fn ($i) => $i->tanggal->toDateString()),
            'penilaian' => $pengajuan->penilaian->firstWhere('bulan', $teks),
            'bisaDinilai' => $pengajuan->bisaDinilai($bulan),
        ];
    }

    private function bulanPeriode(Pengajuan $pengajuan): array
    {
        $pilihan = [];
        $awal = $pengajuan->tanggal_mulai->copy()->startOfMonth();
        $akhir = $pengajuan->tanggal_selesai->copy()->startOfMonth();

        for ($tanggal = $awal->copy(); $tanggal->lte($akhir); $tanggal->addMonth()) {
            $pilihan[] = $tanggal->format('Y-m');
        }

        return $pilihan;
    }

    private function anakDidik(Pegawai $pembimbing)
    {
        return $pembimbing->bimbingan()
            ->with(['user.profil', 'penilaian'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->latest('tanggal_selesai')
            ->get()
            ->each(fn ($item) => $item->belum = $this->bulanBelumDinilai($item));
    }

    /** Bulan yang sudah boleh dinilai tapi nilainya masih kosong. */
    private function bulanBelumDinilai(Pengajuan $pengajuan): array
    {
        return array_values(array_filter(
            $pengajuan->daftarBulan(),
            fn ($teks) => ! $pengajuan->penilaian->contains('bulan', $teks)
                && $pengajuan->bisaDinilai(Carbon::createFromFormat('!Y-m', $teks))
        ));
    }

    private function terpilih(): ?Pegawai
    {
        return session(self::SESI) ? Pegawai::find(session(self::SESI)) : null;
    }

    private function cekBimbingan(Pengajuan $pengajuan): void
    {
        abort_unless(
            $pengajuan->status === 'diterima'
                && $pengajuan->pembimbing_id !== null
                && $pengajuan->pembimbing_id === (int) session(self::SESI)
                && $pengajuan->tanggal_mulai->lte(today()),
            403,
            'Peserta ini bukan bimbingan kamu.'
        );
    }
}