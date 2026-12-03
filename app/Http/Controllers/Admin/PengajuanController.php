<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    private const BERKAS = [
        'surat' => 'file_surat',
        'cv' => 'file_cv',
        'proposal' => 'file_proposal',
        'projek' => 'file_rencana_projek',
    ];

    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:diajukan,diproses,diterima,selesai,ditolak',
        ]);

        $status = $request->query('status') ?: null;
        $query = Pengajuan::with('user.profil')->latest('id');

        match ($status) {
            'selesai' => $query->where('status', 'diterima')->whereDate('tanggal_selesai', '<', today()),
            'diterima' => $query->where('status', 'diterima')->whereDate('tanggal_selesai', '>=', today()),
            null => null,
            default => $query->where('status', $status),
        };

        $daftar = $query->get();

        return view('admin.pengajuan.index', compact('daftar', 'status'));
    }

    public function show(Pengajuan $pengajuan)
    {
        if ($pengajuan->status === 'diajukan') {
            $pengajuan->update(['status' => 'diproses']);
        }

        $pesertaLain = Pengajuan::with('user')
            ->where('status', 'diterima')
            ->where('id', '!=', $pengajuan->id)
            ->whereDate('tanggal_mulai', '<=', $pengajuan->tanggal_selesai)
            ->whereDate('tanggal_selesai', '>=', $pengajuan->tanggal_mulai)
            ->get();

        $terbanyak = $this->hitungTerbanyak($pengajuan, $pesertaLain);
        $kuota = $pengajuan->periode->kuota;

        return view('admin.pengajuan.show', compact('pengajuan', 'pesertaLain', 'terbanyak', 'kuota'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        abort_unless(in_array($pengajuan->status, ['diajukan', 'diproses']), 403, 'Pengajuan ini sudah diputuskan.');

        $data = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'nama_pembimbing' => 'required_if:status,diterima|nullable|string|max:100',
            'catatan_admin' => 'required_if:status,ditolak|nullable|string|max:500',
            'file_loa' => [
                Rule::requiredIf($request->status === 'diterima'),
                'nullable', 'file', 'mimes:pdf', 'max:2048',
            ],
        ]);

        if ($data['status'] === 'diterima') {
            $data['file_loa'] = $request->file('file_loa')->store('loa', 'local');
        } else {
            $data['nama_pembimbing'] = null;
            unset($data['file_loa']);
        }

        $pengajuan->update($data);

        if ($data['status'] === 'diterima') {
            Notifikasi::kirim(
                $pengajuan->user,
                'Selamat, kamu diterima magang',
                'Surat LOA bisa diunduh di halaman Pengajuan.',
                route('mahasiswa.pengajuan.index', [], false)
            );
        } else {
            Notifikasi::kirim(
                $pengajuan->user,
                'Pengajuan ditolak',
                $data['catatan_admin'],
                route('mahasiswa.pengajuan.index', [], false)
            );
        }

        return redirect()->route('admin.pengajuan.index')
            ->with('sukses', 'Pengajuan '.$pengajuan->user->name.' berhasil '.$data['status'].'.');
    }

    public function berkas(Pengajuan $pengajuan, string $jenis)
    {
        $file = $pengajuan->{self::BERKAS[$jenis]};

        abort_unless($file, 404);

        return Storage::disk('local')->response($file);
    }

    public function loa(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->file_loa, 404);

        return Storage::disk('local')->response($pengajuan->file_loa);
    }

    private function hitungTerbanyak(Pengajuan $pengajuan, $pesertaLain)
    {
        $daftarTanggal = $pesertaLain->pluck('tanggal_mulai')->push($pengajuan->tanggal_mulai);
        $terbanyak = 0;

        foreach ($daftarTanggal as $tanggal) {
            $tanggal = $tanggal->max($pengajuan->tanggal_mulai);

            $jumlah = $pesertaLain
                ->filter(fn ($p) => $tanggal->between($p->tanggal_mulai, $p->tanggal_selesai))
                ->count();

            $terbanyak = max($terbanyak, $jumlah);
        }

        return $terbanyak;
    }
}