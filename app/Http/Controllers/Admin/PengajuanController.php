<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Pengajuan::with('user.profil')->latest('id');

        if ($status) {
            $query->where('status', $status);
        }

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
        abort_unless(in_array($pengajuan->status, ['diajukan', 'diproses', 'diterima']), 403);

        $data = $request->validate([
            'status' => $pengajuan->status === 'diterima' ? 'required|in:diterima' : 'required|in:diterima,revisi,ditolak',
            'nama_pembimbing' => 'required_if:status,diterima|nullable|string|max:100',
            'catatan_admin' => 'required_if:status,revisi,ditolak|nullable|string|max:500',
            'file_loa' => [
                Rule::requiredIf($request->status === 'diterima' && ! $pengajuan->file_loa),
                'nullable', 'file', 'mimes:pdf', 'max:2048',
            ],
        ]);

        if ($data['status'] !== 'diterima') {
            $data['nama_pembimbing'] = null;
        }

        if ($request->hasFile('file_loa') && $data['status'] === 'diterima') {
            $data['file_loa'] = $request->file('file_loa')->store('loa', 'local');
        } else {
            unset($data['file_loa']);
        }

        $statusLama = $pengajuan->status;

        $pengajuan->update($data);

        if ($statusLama !== $data['status']) {
            [$judul, $isi] = match ($data['status']) {
                'diterima' => ['Selamat, kamu diterima magang', 'Surat LOA bisa diunduh di halaman Pengajuan.'],
                'revisi' => ['Pengajuan perlu direvisi', $data['catatan_admin'] ?? ''],
                'ditolak' => ['Pengajuan ditolak', $data['catatan_admin'] ?? ''],
            };

            Notifikasi::kirim($pengajuan->user, $judul, $isi, route('mahasiswa.pengajuan.index', [], false));
        }

        return back()->with('sukses', 'Keputusan berhasil disimpan.');
    }

    public function berkas(Pengajuan $pengajuan, string $jenis)
    {
        $file = $jenis === 'surat' ? $pengajuan->file_surat : $pengajuan->file_cv;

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