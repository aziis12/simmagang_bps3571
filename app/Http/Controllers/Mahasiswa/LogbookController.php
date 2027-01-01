<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\Pegawai;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $pengajuan = $this->magang($request);
        $halangan = $this->halangan($pengajuan);
        $pengajuan->load(['absensi', 'logbook.pegawai']);

        $bulanAwal = $pengajuan->tanggal_mulai->copy()->startOfMonth();
        $bulanAkhir = $pengajuan->tanggal_selesai->copy()->min(today())->startOfMonth();
        $bulan = isset($data['bulan'])
            ? Carbon::createFromFormat('!Y-m', $data['bulan'])
            : today()->startOfMonth();
        $bulan = $bulan->max($bulanAwal)->min($bulanAkhir);
        $ringkasan = $pengajuan->ringkasanLogbook($bulan);
        $semuaLogbook = $pengajuan->logbook;
        $dari = $data['dari'] ?? '';
        $sampai = $data['sampai'] ?? '';
        $daftar = $semuaLogbook
            ->filter(fn ($item) => $item->tanggal->isSameMonth($bulan))
            ->when($dari, fn ($isi, $tanggal) => $isi->filter(
                fn ($item) => $item->tanggal->toDateString() >= $tanggal
            ))
            ->when($sampai, fn ($isi, $tanggal) => $isi->filter(
                fn ($item) => $item->tanggal->toDateString() <= $tanggal
            ))
            ->sortBy([['tanggal', 'desc'], ['jam_mulai', 'asc'], ['id', 'asc']])
            ->values();

        // ?ubah=ID mengisi form dengan kegiatan yang mau diperbaiki.
        $diubah = $halangan === null ? $daftar->firstWhere('id', (int) $request->query('ubah')) : null;

        $pegawai = Pegawai::where('aktif', true)
            ->when($diubah?->pegawai_id, fn ($query, $id) => $query->orWhere('id', $id))
            ->orderBy('nama')
            ->get();

        // Jam mulai kegiatan baru melanjutkan jam selesai kegiatan terakhir hari ini.
        $hariIni = $semuaLogbook->filter(fn ($item) => $item->tanggal->isToday());
        $jamLanjut = substr((string) $hariIni->max('jam_selesai'), 0, 5);

        $tanggalAwal = $pengajuan->tanggal_mulai->toDateString();
        $tanggalAkhir = $pengajuan->tanggal_selesai->copy()->min(today())->toDateString();

        return view('mahasiswa.logbook', compact(
            'daftar', 'halangan', 'diubah', 'pegawai', 'jamLanjut', 'tanggalAwal', 'tanggalAkhir',
            'bulan', 'bulanAwal', 'bulanAkhir', 'ringkasan', 'dari', 'sampai'
        ));
    }

    public function simpan(Request $request)
    {
        $pengajuan = $this->bolehIsi($request);
        $data = $this->periksa($request, $pengajuan);

        $pengajuan->logbook()->create($data + ['status' => 'disetujui']);

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan berhasil ditambahkan.');
    }

    public function ubah(Request $request, Logbook $logbook)
    {
        $pengajuan = $this->bolehIsi($request);
        $this->milik($pengajuan, $logbook);

        $logbook->update($this->periksa($request, $pengajuan, $logbook));

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan berhasil diperbarui.');
    }

    public function hapus(Request $request, Logbook $logbook)
    {
        $pengajuan = $this->bolehIsi($request);
        $this->milik($pengajuan, $logbook);

        $logbook->delete();

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan dihapus.');
    }

    private function periksa(Request $request, Pengajuan $pengajuan, ?Logbook $logbook = null): array
    {
        $awal = $pengajuan->tanggal_mulai->toDateString();
        $akhir = $pengajuan->tanggal_selesai->copy()->min(today())->toDateString();
        $pilihanPegawai = Pegawai::where('aktif', true)
            ->when($logbook?->pegawai_id, fn ($query, $id) => $query->orWhere('id', $id))
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->push(Logbook::LAINNYA)
            ->all();

        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$awal, 'before_or_equal:'.$akhir],
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'pegawai_id' => ['required', Rule::in($pilihanPegawai)],
            'kegiatan' => 'required|string|min:5|max:2000',
        ], [
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum magang dimulai.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melewati hari ini atau akhir magang.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ], [
            'tanggal' => 'tanggal',
            'jam_mulai' => 'jam mulai',
            'jam_selesai' => 'jam selesai',
            'pegawai_id' => 'pemberi tugas',
        ]);

        $data['pegawai_id'] = $data['pegawai_id'] === Logbook::LAINNYA
            ? null
            : (int) $data['pegawai_id'];

        $this->periksaTanggal($pengajuan, Carbon::createFromFormat('!Y-m-d', $data['tanggal']));

        $bentrok = $pengajuan->logbook()
            ->whereDate('tanggal', $data['tanggal'])
            ->when($logbook, fn ($query) => $query->whereKeyNot($logbook->id))
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->first();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam bentrok dengan kegiatan '.$bentrok->rentangJam().'.',
            ]);
        }

        return $data;
    }

    private function periksaTanggal(Pengajuan $pengajuan, Carbon $tanggal): void
    {
        $pesan = null;
        $absen = $pengajuan->absensi()->whereDate('tanggal', $tanggal->toDateString())->first();
        $buka = substr($pengajuan->periode->buka_logbook, 0, 5);

        if (! Absensi::hariKerja($tanggal)) {
            $pesan = 'Tanggal itu hari libur.';
        } elseif (in_array($absen?->status, ['sakit', 'izin', 'alpa'])) {
            $pesan = 'Tanggal itu tercatat '.$absen->status.', logbook tidak perlu diisi.';
        } elseif ($tanggal->isToday() && now()->format('H:i') < $buka) {
            $pesan = 'Logbook hari ini dibuka pukul '.$buka.'.';
        }

        if ($pesan) {
            throw ValidationException::withMessages(['tanggal' => $pesan]);
        }
    }

    private function milik(Pengajuan $pengajuan, Logbook $logbook): void
    {
        abort_unless($logbook->pengajuan_id === $pengajuan->id, 403);
    }

    private function bolehIsi(Request $request): Pengajuan
    {
        $pengajuan = $this->magang($request);
        $halangan = $this->halangan($pengajuan);

        abort_if($halangan !== null, 403, $halangan ?? '');

        return $pengajuan;
    }

    private function magang(Request $request)
    {
        $pengajuan = $request->user()->magangDimulai();

        abort_unless($pengajuan, 403, 'Menu logbook aktif saat magang sudah dimulai.');

        return $pengajuan;
    }

    private function halangan(Pengajuan $pengajuan)
    {
        return $pengajuan->tanggal_selesai->lt(today()) ? 'Masa magang sudah selesai.' : null;
    }
}