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
        $pengajuan = $this->magang($request);
        $halangan = $this->halangan($pengajuan);

        $daftar = $pengajuan->logbook()
            ->with('pegawai')
            ->orderByDesc('tanggal')
            ->orderBy('jam_mulai')
            ->orderBy('id')
            ->get();

        // ?ubah=ID mengisi form dengan kegiatan yang mau diperbaiki.
        $diubah = $halangan === null ? $daftar->firstWhere('id', (int) $request->query('ubah')) : null;

        $pegawai = Pegawai::where('aktif', true)
            ->when($diubah?->pegawai_id, fn ($query, $id) => $query->orWhere('id', $id))
            ->orderBy('nama')
            ->get();

        // Jam mulai kegiatan baru melanjutkan jam selesai kegiatan terakhir hari ini.
        $hariIni = $daftar->filter(fn ($item) => $item->tanggal->isToday());
        $jamLanjut = substr((string) $hariIni->max('jam_selesai'), 0, 5);

        $tanggalAwal = $pengajuan->tanggal_mulai->toDateString();
        $tanggalAkhir = $pengajuan->tanggal_selesai->copy()->min(today())->toDateString();

        return view('mahasiswa.logbook', compact(
            'daftar', 'halangan', 'diubah', 'pegawai', 'jamLanjut', 'tanggalAwal', 'tanggalAkhir'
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

        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$awal, 'before_or_equal:'.$akhir],
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'pegawai_id' => ['required', Rule::exists('pegawai', 'id')->where(function ($query) use ($logbook) {
                $query->where('aktif', true)->orWhere('id', $logbook?->pegawai_id);
            })],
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