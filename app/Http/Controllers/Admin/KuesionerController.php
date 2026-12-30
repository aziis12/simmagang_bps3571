<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    public function index()
    {
        $daftar = Pertanyaan::with('jawaban.pengajuan.pembimbing')->orderBy('id')->get();

        return view('admin.kuesioner', compact('daftar'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'soal' => 'nullable|array|max:100',
            'soal.*.id' => 'nullable|integer',
            'soal.*.untuk' => 'required|in:bps,pembimbing',
            'soal.*.jenis' => 'required|in:nilai,isian',
            'soal.*.teks' => 'required|string|max:255',
            'soal.*.aktif' => 'nullable|boolean',
        ], [
            'soal.*.teks.required' => 'Ada pertanyaan yang masih kosong.',
        ]);

        DB::transaction(function () use ($data) {
            $disimpan = [];

            foreach ($data['soal'] ?? [] as $soal) {
                $item = Pertanyaan::findOrNew($soal['id'] ?? null);

                // Sasaran dan bentuk jawaban dikunci kalau sudah ada jawaban.
                if (! $item->exists || ! $item->jawaban()->exists()) {
                    $item->untuk = $soal['untuk'];
                    $item->jenis = $soal['jenis'];
                }

                $item->teks = $soal['teks'];
                $item->aktif = ! empty($soal['aktif']);
                $item->save();

                $disimpan[] = $item->id;
            }

            // Yang dihapus dari daftar: kalau sudah dijawab hanya dinonaktifkan.
            foreach (Pertanyaan::whereNotIn('id', $disimpan)->get() as $item) {
                $item->jawaban()->exists() ? $item->update(['aktif' => false]) : $item->delete();
            }
        });

        return back()->with('sukses', 'Semua pertanyaan disimpan.');
    }
}