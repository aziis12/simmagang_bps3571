<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        $perluDinilai = collect();
        $sudahDinilai = 0;

        foreach ($daftar as $pengajuan) {
            foreach ($pengajuan->daftarBulan() as $teks) {
                $bulan = Carbon::createFromFormat('!Y-m', $teks);

                if ($pengajuan->penilaian->contains('bulan', $teks)) {
                    $sudahDinilai++;
                } elseif ($pengajuan->bisaDinilai($bulan)) {
                    $perluDinilai->push((object) ['pengajuan' => $pengajuan, 'bulan' => $bulan]);
                }
            }
        }

        return view('pembimbing.dashboard', compact('pembimbing', 'daftar', 'perluDinilai', 'sudahDinilai'));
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

    /** Daftar penilaian semua anak didik dalam satu bulan. */
    public function penilaian(Request $request)
    {
        $pembimbing = $this->terpilih();

        if (! $pembimbing) {
            return redirect()->route('pembimbing.dashboard');
        }

        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $teks = $request->query('bulan') ?: today()->format('Y-m');
        $bulan = Carbon::createFromFormat('!Y-m', $teks);

        $daftar = $this->anakDidik($pembimbing)
            ->filter(fn ($item) => in_array($teks, $item->daftarBulan()))
            ->values();

        return view('pembimbing.penilaian', compact('bulan', 'daftar'));
    }

    /** Form nilai satu peserta. */
    public function penilaianDetail(Request $request, Pengajuan $pengajuan)
    {
        return view('pembimbing.penilaian-detail', $this->dataPeserta($request, $pengajuan));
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

        $data = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'nilai' => 'required|integer|between:0,100',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $bulan = Carbon::createFromFormat('!Y-m', $data['bulan']);

        abort_unless($pengajuan->bisaDinilai($bulan), 403, 'Bulan ini belum bisa dinilai.');

        $pengajuan->penilaian()->updateOrCreate(['bulan' => $data['bulan']], [
            'pegawai_id' => session(self::SESI),
            'nilai' => $data['nilai'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        return redirect()->route('pembimbing.penilaian.detail', [$pengajuan, 'bulan' => $data['bulan']])
            ->with('sukses', 'Nilai tersimpan.');
    }

    private function dataPeserta(Request $request, Pengajuan $pengajuan): array
    {
        $this->cekBimbingan($pengajuan);
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $pilihan = $pengajuan->daftarBulan();
        $teks = in_array($request->query('bulan'), $pilihan) ? $request->query('bulan') : end($pilihan);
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

    private function anakDidik(Pegawai $pembimbing)
    {
        return $pembimbing->bimbingan()
            ->with(['user.profil', 'penilaian'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->latest('tanggal_selesai')
            ->get();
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