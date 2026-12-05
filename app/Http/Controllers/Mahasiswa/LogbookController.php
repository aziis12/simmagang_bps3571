<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $pengajuan = $this->magang($request);
        $hariIni = $pengajuan->logbook()->whereDate('tanggal', today())->first();
        $halangan = $this->halangan($pengajuan);
        $logbook = $pengajuan->logbook()->latest('tanggal')->get();

        return view('mahasiswa.logbook', compact('hariIni', 'halangan', 'logbook'));
    }

    public function simpan(Request $request)
    {
        $pengajuan = $this->magang($request);
        $halangan = $this->halangan($pengajuan);

        abort_if($halangan !== null, 403, $halangan ?? '');

        $data = $this->validasi($request);
        $logbook = $pengajuan->logbook()->whereDate('tanggal', today())->first();

        abort_if($logbook?->status === 'disetujui', 403, 'Logbook yang sudah disetujui tidak bisa diubah.');

        if ($logbook) {
            $logbook->update($data + ['status' => 'menunggu']);
        } else {
            $pengajuan->logbook()->create($data + ['tanggal' => today()]);
            $this->kabariAdmin($request, $pengajuan, 'Logbook baru', ' mengirim logbook.');
        }

        return back()->with('sukses', 'Logbook berhasil disimpan.');
    }

    public function perbaiki(Request $request, Logbook $logbook)
    {
        abort_unless($logbook->pengajuan->user_id === $request->user()->id, 403);
        abort_unless($logbook->status === 'perbaikan', 403, 'Logbook ini tidak sedang diminta perbaikan.');

        $logbook->update($this->validasi($request) + ['status' => 'menunggu']);
        $this->kabariAdmin($request, $logbook->pengajuan, 'Perbaikan logbook', ' mengirim perbaikan logbook.');

        return back()->with('sukses', 'Perbaikan berhasil dikirim.');
    }

    private function kabariAdmin(Request $request, Pengajuan $pengajuan, string $judul, string $isi)
    {
        Notifikasi::kirimKeAdmin(
            $judul,
            $request->user()->name.$isi,
            route('admin.logbook.peserta', $pengajuan, false)
        );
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

    private function validasi(Request $request)
    {
        return $request->validate(['kegiatan' => 'required|string|min:10|max:2000']);
    }
}