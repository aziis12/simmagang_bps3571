<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\Situs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NilaiAkhirController extends Controller
{
    // File Word kadang terbaca sebagai zip atau ms-office, jadi ikut diizinkan. Ekstensinya tetap dibatasi.
    private const ATURAN = 'required|file|extensions:pdf,doc,docx|max:2048|mimetypes:application/pdf,application/msword,'
        .'application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,'
        .'application/vnd.ms-office,application/x-ole-storage,application/CDFV2';

    /** Mahasiswa mengunggah rubrik kampus. */
    public function rubrik(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id && $pengajuan->status === 'diterima', 403);
        abort_if($pengajuan->file_nilai_akhir, 403, 'Nilai akhir sudah keluar, rubrik tidak bisa diganti.');

        $request->validate(['file_rubrik' => self::ATURAN], [], ['file_rubrik' => 'rubrik']);

        $this->ganti($pengajuan, 'file_rubrik', $request, 'rubrik');

        return back()->with('sukses', 'Rubrik terkirim.');
    }

    /** Pembimbing mengunggah penilaian yang sudah diisi. */
    public function hasil(Request $request, Pengajuan $pengajuan)
    {
        $this->cekPembimbing($pengajuan);
        abort_if($pengajuan->selesai(), 403, 'Arsip peserta selesai magang bersifat hanya-baca.');

        $request->validate(['file_nilai_akhir' => self::ATURAN], [], ['file_nilai_akhir' => 'file penilaian']);

        $this->ganti($pengajuan, 'file_nilai_akhir', $request, 'nilai-akhir');

        Notifikasi::kirim(
            $pengajuan->user,
            'Nilai akhir sudah tersedia',
            'Pembimbing sudah mengunggah penilaian magangmu.',
            route('mahasiswa.penilaian', [], false),
            true
        );

        return back()->with('sukses', 'Penilaian akhir terkirim.');
    }

    public function unduh(Request $request, Pengajuan $pengajuan, string $jenis)
    {
        $user = $request->user();

        if ($user->role === 'pembimbing') {
            $this->cekPembimbing($pengajuan);
        } else {
            abort_unless($user->role === 'admin' || $pengajuan->user_id === $user->id, 403);
        }

        $path = $jenis === 'rubrik' ? $pengajuan->file_rubrik : $pengajuan->file_nilai_akhir;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $judul = $jenis === 'rubrik' ? 'Rubrik' : 'Nilai Akhir';
        $nama = trim(preg_replace('/[^\pL\pN ]+/u', ' ', $pengajuan->user->name));

        return Storage::disk('local')->download($path, $judul.' - '.$nama.'.'.pathinfo($path, PATHINFO_EXTENSION));
    }

    public function pratinjau(Request $request, Pengajuan $pengajuan, string $jenis)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $path = $jenis === 'rubrik' ? $pengajuan->file_rubrik : $pengajuan->file_nilai_akhir;

        abort_unless(
            $path && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf'
                && Storage::disk('local')->exists($path),
            404
        );

        $judul = $jenis === 'rubrik' ? 'Rubrik' : 'Nilai Akhir';
        $nama = trim(preg_replace('/[^\pL\pN ]+/u', ' ', $pengajuan->user->name));

        return Storage::disk('local')->response($path, $judul.' - '.$nama.'.pdf', [
            'Content-Disposition' => 'inline; filename="'.$judul.' - '.$nama.'.pdf"',
        ]);
    }

    /** Admin mengunggah template penilaian kantor. */
    public function unggahTemplate(Request $request)
    {
        $request->validate(['template' => self::ATURAN], [], ['template' => 'template']);

        $lama = Situs::ambil('template_nilai');
        $file = $request->file('template');
        $path = $file->storeAs('template', Str::random(40).'.'.strtolower($file->getClientOriginalExtension()), 'local');

        Situs::simpan('template_nilai', $path);

        if ($lama) {
            Storage::disk('local')->delete($lama);
        }

        return back()->with('sukses', 'Template tersimpan.');
    }

    public function template(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'pembimbing']), 403);

        $path = Situs::ambil('template_nilai');

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, 'Template Penilaian Kantor.'.pathinfo($path, PATHINFO_EXTENSION));
    }

    private function ganti(Pengajuan $pengajuan, string $kolom, Request $request, string $folder): void
    {
        $lama = $pengajuan->{$kolom};
        $file = $request->file($kolom);
        $path = $file->storeAs($folder, Str::random(40).'.'.strtolower($file->getClientOriginalExtension()), 'local');

        $pengajuan->update([$kolom => $path]);

        if ($lama) {
            Storage::disk('local')->delete($lama);
        }
    }

    private function cekPembimbing(Pengajuan $pengajuan): void
    {
        abort_unless(
            $pengajuan->status === 'diterima' && $pengajuan->pembimbing_id === (int) session('pembimbing_id'),
            403,
            'Peserta ini bukan bimbingan kamu.'
        );
    }
}