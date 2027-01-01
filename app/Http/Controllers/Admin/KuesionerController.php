<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jawaban;
use App\Models\Pengajuan;
use App\Models\Pertanyaan;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KuesionerController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Pertanyaan::whereNotNull('aspek')->orderBy('id')->get();

        if ($request->query('lihat') !== 'jawaban') {
            return view('admin.kuesioner', compact('daftar'));
        }

        $jawaban = Jawaban::whereIn('pertanyaan_id', $daftar->pluck('id'))->get();
        $peserta = Pengajuan::with('user.profil')->whereIn('id', $jawaban->pluck('pengajuan_id'))->get();
        $tanggal = Sertifikat::pluck('kuesioner_pada', 'pengajuan_id');
        $dipilih = $peserta->firstWhere('id', (int) $request->query('peserta'));

        return view('admin.kuesioner-jawaban', compact('daftar', 'jawaban', 'peserta', 'tanggal', 'dipilih'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'soal' => 'nullable|array|max:100',
            'soal.*.id' => 'nullable|integer',
            'soal.*.aspek' => 'required|string|max:100',
            'soal.*.jenis' => ['required', Rule::in(array_keys(Pertanyaan::JENIS))],
            'soal.*.teks' => 'required|string|max:255',
            'soal.*.aktif' => 'nullable|boolean',
        ], [
            'soal.*.aspek.required' => 'Ada aspek evaluasi yang masih kosong.',
            'soal.*.teks.required' => 'Ada pertanyaan yang masih kosong.',
        ]);

        DB::transaction(function () use ($data) {
            $disimpan = [];

            foreach ($data['soal'] ?? [] as $soal) {
                $item = Pertanyaan::findOrNew($soal['id'] ?? null);
                $item->aspek = $soal['aspek'];
                $item->teks = $soal['teks'];
                $item->aktif = ! empty($soal['aktif']);

                // Bentuk jawaban tidak boleh berubah kalau sudah ada yang menjawab.
                if (! $item->exists || ! $item->jawaban()->exists()) {
                    $item->jenis = $soal['jenis'];
                }

                $item->save();

                $disimpan[] = $item->id;
            }

            // Yang dihapus dari daftar: kalau sudah dijawab hanya dinonaktifkan.
            foreach (Pertanyaan::whereNotNull('aspek')->whereNotIn('id', $disimpan)->get() as $item) {
                $item->jawaban()->exists() ? $item->update(['aktif' => false]) : $item->delete();
            }
        });

        return back()->with('sukses', 'Semua pertanyaan disimpan.');
    }
}