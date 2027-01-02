<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function index(Request $request)
    {
        $lihat = in_array($request->query('lihat'), ['sudah', 'semua', 'selesai']) ? $request->query('lihat') : 'perlu';

        $sertifikat = Sertifikat::all()->keyBy('pengajuan_id');
        $perlu = Sertifikat::perluDibuat()->pluck('id');

        $daftar = Pengajuan::with('user.profil')
            ->where('status', 'diterima')
            ->orderBy('tanggal_selesai')
            ->get()
            ->filter(fn ($p) => match ($lihat) {
                'perlu' => $perlu->contains($p->id),
                'sudah' => (bool) $sertifikat->get($p->id)?->file,
                'selesai' => $p->selesai(),
                default => true,
            });

        return view('admin.sertifikat', compact('daftar', 'sertifikat', 'perlu', 'lihat'));
    }

    public function simpan(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima', 404);

        $request->validate(
            ['file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'],
            [],
            ['file' => 'file sertifikat']
        );

        $sertifikat = Sertifikat::firstOrCreate(['pengajuan_id' => $pengajuan->id]);
        $lama = $sertifikat->file;

        $sertifikat->update(['file' => $request->file('file')->store('sertifikat', 'local')]);

        if ($lama) {
            Storage::disk('local')->delete($lama);
        }

        Notifikasi::kirim(
            $pengajuan->user,
            'Sertifikat magang sudah diunggah',
            'Isi kuesioner di menu Sertifikat untuk mengunduhnya.',
            route('mahasiswa.sertifikat', [], false),
            true
        );

        return back()->with('sukses', 'Sertifikat tersimpan.');
    }

    public function pratinjau(Pengajuan $pengajuan)
    {
        $file = Sertifikat::where('pengajuan_id', $pengajuan->id)->value('file');

        abort_unless($file && Storage::disk('local')->exists($file), 404);

        return Storage::disk('local')->response($file);
    }

    public function unduh(Pengajuan $pengajuan)
    {
        $file = Sertifikat::where('pengajuan_id', $pengajuan->id)->value('file');

        abort_unless($file && Storage::disk('local')->exists($file), 404);

        $nama = trim(preg_replace('/[^\pL\pN ]+/u', ' ', $pengajuan->user->name));

        return Storage::disk('local')->download(
            $file,
            'Sertifikat - '.$nama.'.'.strtolower(pathinfo($file, PATHINFO_EXTENSION))
        );
    }

    public function hapus(Pengajuan $pengajuan)
    {
        $sertifikat = Sertifikat::where('pengajuan_id', $pengajuan->id)->firstOrFail();

        if ($sertifikat->file) {
            Storage::disk('local')->delete($sertifikat->file);
        }

        $sertifikat->update(['file' => null]);

        return back()->with('sukses', 'Sertifikat dihapus.');
    }
}