<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pengajuan;
use App\Services\RekapPenilaianMagang;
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
        $aktif = $daftar->reject(fn ($item) => $item->selesai())->values();

        return view('pembimbing.dashboard', compact('pembimbing', 'daftar', 'aktif'));
    }

    public function daftar(Request $request)
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $request->validate(['arsip' => ['nullable', 'boolean']]);
        $arsip = $request->boolean('arsip');
        $daftar = $this->anakDidik($pembimbing)
            ->filter(fn ($item) => $item->selesai() === $arsip)
            ->values();

        return view('pembimbing.daftar', compact('pembimbing', 'daftar', 'arsip'));
    }

    /** Rekap penilaian seluruh anak didik dalam satu periode magang. */
    public function penilaian(Request $request)
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $request->validate(['arsip' => ['nullable', 'boolean']]);
        $arsip = $request->boolean('arsip');
        $anakDidik = $pembimbing->bimbingan()
            ->with(['user.profil', 'penilaian', 'periode'])
            ->where('status', 'diterima')
            ->get()
            ->filter(fn ($item) => $item->selesai() === $arsip)
            ->values();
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

        ['bulanList' => $bulanList, 'peserta' => $peserta] = app(RekapPenilaianMagang::class)->susun($pesertaPengajuan);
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

        return view('pembimbing.penilaian', [
            'periode' => $periode,
            'periodePilihan' => $periodePilihan,
            'bulanList' => $bulanList,
            'peserta' => $peserta,
            'mode' => 'pembimbing',
            'bacaSaja' => $arsip,
            'bisaUnduh' => true,
            'routePenilaian' => 'pembimbing.penilaian',
            'arsip' => $arsip,
        ]);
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

    public function nilaiAkhirDaftar(Request $request)
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $request->validate(['arsip' => ['nullable', 'boolean']]);
        $arsip = $request->boolean('arsip');
        $daftar = $this->anakDidik($pembimbing)
            ->filter(fn ($item) => $item->selesai() === $arsip)
            ->sortBy(fn ($item) => $item->user->name)
            ->values();

        return view('pembimbing.nilai-akhir', compact('daftar', 'arsip'));
    }

    public function nilaiAkhir(Pengajuan $pengajuan)
    {
        $this->cekBimbingan($pengajuan);

        $pengajuan->load(['user.profil']);

        return view('pembimbing.nilai-akhir-peserta', [
            'pengajuan' => $pengajuan,
            'bacaSaja' => $pengajuan->selesai(),
        ]);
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
        abort_if($pengajuan->selesai(), 403, 'Arsip peserta selesai magang bersifat hanya-baca.');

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
        abort_if($pengajuan->selesai(), 403, 'Arsip peserta selesai magang bersifat hanya-baca.');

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
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'lihat' => ['nullable', 'in:logbook,presensi'],
        ]);

        $pilihan = $this->bulanPeriode($pengajuan);
        $bulanIni = today()->format('Y-m');
        $teks = in_array($request->query('bulan'), $pilihan)
            ? $request->query('bulan')
            : (in_array($bulanIni, $pilihan) ? $bulanIni : end($pilihan));
        $bulan = Carbon::createFromFormat('!Y-m', $teks);
        $lihat = $request->query('lihat', 'logbook');

        $pengajuan->load(['user.profil', 'absensi', 'logbook.pegawai', 'penilaian']);

        return [
            'pengajuan' => $pengajuan,
            'bulan' => $bulan,
            'pilihan' => $pilihan,
            'ringkasan' => $pengajuan->ringkasanLogbook($bulan),
            'logbook' => $pengajuan->logbookBulan($bulan)->groupBy(fn ($i) => $i->tanggal->toDateString()),
            'presensi' => collect($pengajuan->rekapBulan($bulan))->reverse()->values(),
            'penilaian' => $pengajuan->penilaian->firstWhere('bulan', $teks),
            'bisaDinilai' => $pengajuan->bisaDinilai($bulan),
            'lihat' => $lihat,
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