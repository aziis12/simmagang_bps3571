<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    public function index()
    {
        $daftar = Pertanyaan::with('jawaban.pengajuan.pembimbing')
            ->orderByDesc('aktif')
            ->orderBy('untuk')
            ->orderBy('id')
            ->get();

        return view('admin.kuesioner', compact('daftar'));
    }

    public function simpan(Request $request)
    {
        Pertanyaan::create($request->validate([
            'untuk' => 'required|in:bps,pembimbing',
            'jenis' => 'required|in:nilai,isian',
            'teks' => 'required|string|max:255',
        ], [], ['teks' => 'pertanyaan']));

        return back()->with('sukses', 'Pertanyaan ditambahkan.');
    }

    public function ubah(Pertanyaan $pertanyaan)
    {
        $pertanyaan->update(['aktif' => ! $pertanyaan->aktif]);

        return back()->with('sukses', 'Status pertanyaan diubah.');
    }

    public function hapus(Pertanyaan $pertanyaan)
    {
        if ($pertanyaan->jawaban()->exists()) {
            $pertanyaan->update(['aktif' => false]);

            return back()->with('sukses', 'Sudah ada jawaban, jadi pertanyaan hanya dinonaktifkan.');
        }

        $pertanyaan->delete();

        return back()->with('sukses', 'Pertanyaan dihapus.');
    }
}