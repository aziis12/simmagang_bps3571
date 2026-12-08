<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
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

        $data = $request->validate(['kegiatan' => 'required|string|min:10|max:2000']);
        $logbook = $pengajuan->logbook()->whereDate('tanggal', today())->first();

        abort_if($logbook?->status === 'disetujui', 403, 'Logbook yang sudah disetujui tidak bisa diubah.');

        if ($logbook) {
            $logbook->update($data);
        } else {
            $pengajuan->logbook()->create($data + ['tanggal' => today()]);

            Notifikasi::kirimKeAdmin(
                'Logbook baru',
                $request->user()->name.' mengirim logbook.',
                route('admin.logbook.peserta', $pengajuan, false)
            );
        }

        return back()->with('sukses', 'Logbook berhasil disimpan.');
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