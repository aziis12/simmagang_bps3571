<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\Pegawai;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $pengajuan = $this->magang($request);
        $halangan = $this->halangan($pengajuan);

        $semua = $pengajuan->logbook()
            ->with('pegawai')
            ->orderByDesc('tanggal')
            ->orderBy('jam_mulai')
            ->orderBy('id')
            ->get();

        $hariIni = $semua->filter(fn ($item) => $item->tanggal->isToday())->values();
        $riwayat = $semua->reject(fn ($item) => $item->tanggal->isToday())
            ->groupBy(fn ($item) => $item->tanggal->toDateString());

        // ?ubah=ID mengisi form dengan kegiatan hari ini yang mau diperbaiki.
        $diubah = $halangan === null ? $hariIni->firstWhere('id', (int) $request->query('ubah')) : null;

        $pegawai = Pegawai::where('aktif', true)
            ->when($diubah?->pegawai_id, fn ($query, $id) => $query->orWhere('id', $id))
            ->orderBy('nama')
            ->get();

        // Jam mulai kegiatan baru melanjutkan jam selesai kegiatan terakhir.
        $jamLanjut = substr((string) $hariIni->max('jam_selesai'), 0, 5);

        return view('mahasiswa.logbook', compact('hariIni', 'halangan', 'riwayat', 'diubah', 'pegawai', 'jamLanjut'));
    }

    public function simpan(Request $request)
    {
        $pengajuan = $this->bolehIsi($request);
        $data = $this->periksa($request, $pengajuan);

        $pengajuan->logbook()->create($data + [
            'tanggal' => today(),
            'status' => 'disetujui',
        ]);

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan berhasil ditambahkan.');
    }

    public function ubah(Request $request, Logbook $logbook)
    {
        $pengajuan = $this->bolehIsi($request);
        $this->milikHariIni($pengajuan, $logbook);

        $logbook->update($this->periksa($request, $pengajuan, $logbook));

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan berhasil diperbarui.');
    }

    public function hapus(Request $request, Logbook $logbook)
    {
        $pengajuan = $this->bolehIsi($request);
        $this->milikHariIni($pengajuan, $logbook);

        $logbook->delete();

        return redirect()->route('mahasiswa.logbook')->with('sukses', 'Kegiatan dihapus.');
    }

    private function periksa(Request $request, Pengajuan $pengajuan, ?Logbook $logbook = null): array
    {
        $data = $request->validate([
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'pegawai_id' => ['required', Rule::exists('pegawai', 'id')->where(function ($query) use ($logbook) {
                $query->where('aktif', true)->orWhere('id', $logbook?->pegawai_id);
            })],
            'kegiatan' => 'required|string|min:5|max:2000',
            'hasil' => 'required|string|min:3|max:2000',
        ], [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ], [
            'jam_mulai' => 'jam mulai',
            'jam_selesai' => 'jam selesai',
            'pegawai_id' => 'pemberi tugas',
        ]);

        $bentrok = $pengajuan->logbook()
            ->whereDate('tanggal', today())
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

    private function milikHariIni(Pengajuan $pengajuan, Logbook $logbook): void
    {
        abort_unless($logbook->pengajuan_id === $pengajuan->id && $logbook->tanggal->isToday(), 403);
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
        if ($pengajuan->tanggal_selesai->lt(today())) {
            return 'Masa magang sudah selesai.';
        }

        if (! Absensi::hariKerja(today())) {
            return 'Hari ini libur.';
        }

        $absen = $pengajuan->absensi()->whereDate('tanggal', today())->first();

        if (in_array($absen?->status, ['sakit', 'izin', 'alpa'])) {
            return 'Hari ini tercatat '.$absen->status.', logbook tidak perlu diisi.';
        }

        $buka = substr($pengajuan->periode->buka_logbook, 0, 5);

        if (now()->format('H:i') < $buka) {
            return 'Logbook dibuka pukul '.$buka.'.';
        }

        return null;
    }
}