<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KuesionerController extends Controller
{
    public function index()
    {
        $daftar = Pertanyaan::with('jawaban')->whereNotNull('opsi')->orderBy('id')->get();

        return view('admin.kuesioner', compact('daftar'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'soal' => 'nullable|array|max:100',
            'soal.*.id' => 'nullable|integer',
            'soal.*.jenis' => 'required|in:radio,dropdown',
            'soal.*.teks' => 'required|string|max:255',
            'soal.*.opsi' => 'required|string|max:2000',
            'soal.*.aktif' => 'nullable|boolean',
        ], [
            'soal.*.teks.required' => 'Ada pertanyaan yang masih kosong.',
            'soal.*.opsi.required' => 'Ada pilihan jawaban yang masih kosong.',
        ]);

        $daftar = [];

        foreach ($data['soal'] ?? [] as $soal) {
            $soal['opsi'] = collect(preg_split('/\r\n|\r|\n/', $soal['opsi']))
                ->map(fn ($teks) => trim($teks))
                ->filter(fn ($teks) => $teks !== '')
                ->unique()
                ->values()
                ->all();

            if (count($soal['opsi']) < 2) {
                throw ValidationException::withMessages([
                    'soal' => 'Setiap pertanyaan minimal punya 2 pilihan jawaban.',
                ]);
            }

            $daftar[] = $soal;
        }

        DB::transaction(function () use ($daftar) {
            $disimpan = [];

            foreach ($daftar as $soal) {
                $item = Pertanyaan::findOrNew($soal['id'] ?? null);
                $item->teks = $soal['teks'];
                $item->jenis = $soal['jenis'];
                $item->opsi = $soal['opsi'];
                $item->aktif = ! empty($soal['aktif']);
                $item->save();

                $disimpan[] = $item->id;
            }

            // Yang dihapus dari daftar: kalau sudah dijawab hanya dinonaktifkan.
            foreach (Pertanyaan::whereNotNull('opsi')->whereNotIn('id', $disimpan)->get() as $item) {
                $item->jawaban()->exists() ? $item->update(['aktif' => false]) : $item->delete();
            }
        });

        return back()->with('sukses', 'Semua pertanyaan disimpan.');
    }
}