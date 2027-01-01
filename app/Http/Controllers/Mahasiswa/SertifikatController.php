<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Jawaban;
use App\Models\Pertanyaan;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function index(Request $request)
    {
        $pengajuan = $this->pengajuan($request);
        $sertifikat = Sertifikat::where('pengajuan_id', $pengajuan->id)->first();
        $waktunya = Sertifikat::waktunya($pengajuan, $sertifikat);
        $pertanyaan = $this->pertanyaanAktif();

        return view('mahasiswa.sertifikat', compact('pengajuan', 'sertifikat', 'waktunya', 'pertanyaan'));
    }

    public function kuesioner(Request $request)
    {
        $pengajuan = $this->pengajuan($request);
        $sertifikat = Sertifikat::where('pengajuan_id', $pengajuan->id)->first();

        abort_unless(Sertifikat::waktunya($pengajuan, $sertifikat), 403, 'Kuesioner belum dibuka.');

        $sertifikat ??= Sertifikat::firstOrCreate(['pengajuan_id' => $pengajuan->id]);
        abort_if($sertifikat->kuesioner_pada, 403, 'Kuesioner sudah kamu isi.');

        $pertanyaan = $this->pertanyaanAktif();

        abort_if($pertanyaan->isEmpty(), 403, 'Kuesioner belum disiapkan admin.');

        $aturan = $nama = [];

        foreach ($pertanyaan as $p) {
            $aturan['jawab.'.$p->id] = match ($p->jenis) {
                'skala' => ['required', 'integer', 'between:1,5'],
                'ya_tidak' => ['required', 'in:Ya,Tidak'],
                default => ['required', 'string', 'max:1000'],
            };
            $nama['jawab.'.$p->id] = 'jawaban "'.$p->teks.'"';
        }

        $data = $request->validate($aturan, [], $nama);

        DB::transaction(function () use ($pertanyaan, $pengajuan, $sertifikat, $data) {
            foreach ($pertanyaan as $p) {
                Jawaban::updateOrCreate(
                    ['pengajuan_id' => $pengajuan->id, 'pertanyaan_id' => $p->id],
                    $p->jenis === 'skala'
                        ? ['nilai' => $data['jawab'][$p->id], 'isian' => null]
                        : ['nilai' => null, 'isian' => $data['jawab'][$p->id]]
                );
            }

            $sertifikat->update(['kuesioner_pada' => now()]);
        });

        return back()->with('sukses', 'Terima kasih, kuesioner terkirim.');
    }

    public function unduh(Request $request)
    {
        $pengajuan = $this->pengajuan($request);
        $sertifikat = Sertifikat::where('pengajuan_id', $pengajuan->id)->first();

        abort_unless(Sertifikat::waktunya($pengajuan, $sertifikat) && $sertifikat?->kuesioner_pada, 403, 'Sertifikat belum bisa diunduh.');
        abort_unless($sertifikat->file && Storage::disk('local')->exists($sertifikat->file), 404);

        $nama = trim(preg_replace('/[^\pL\pN ]+/u', ' ', $request->user()->name));

        return Storage::disk('local')->download($sertifikat->file, 'Sertifikat - '.$nama.'.'.pathinfo($sertifikat->file, PATHINFO_EXTENSION));
    }

    private function pertanyaanAktif()
    {
        return Pertanyaan::where('aktif', true)->whereNotNull('aspek')->orderBy('id')->get();
    }

    private function pengajuan(Request $request)
    {
        $pengajuan = $request->user()->pengajuan()->where('status', 'diterima')->latest('id')->first();

        abort_unless($pengajuan, 403, 'Menu sertifikat aktif setelah pengajuanmu diterima.');

        return $pengajuan;
    }
}