<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ArsipController extends Controller
{
    private const BERKAS = [
        'Surat Pengajuan' => 'file_surat',
        'CV' => 'file_cv',
        'Proposal Magang' => 'file_proposal',
        'Surat Balasan' => 'file_loa',
        'Rubrik Penilaian' => 'file_rubrik',
        'Nilai Akhir' => 'file_nilai_akhir',
    ];

    public function index(Request $request)
    {
        $data = $request->validate([
            'cari' => 'nullable|string|max:100',
        ]);

        $daftar = Pengajuan::with('user.profil')
            ->when($data['cari'] ?? null, function ($query, $cari) {
                $query->whereHas('user', function ($query) use ($cari) {
                    $query->where('name', 'like', '%'.$cari.'%');
                });
            })
            ->latest('id')
            ->get();

        return view('admin.arsip', [
            'daftar' => $daftar,
            'cari' => $data['cari'] ?? '',
        ]);
    }

    public function satu(Pengajuan $pengajuan)
    {
        return $this->unduh([$pengajuan]);
    }

    public function banyak(Request $request)
    {
        $data = $request->validate([
            'pengajuan' => 'required|array|min:1',
            'pengajuan.*' => 'required|integer|exists:pengajuan,id',
        ], [
            'pengajuan.required' => 'Pilih minimal satu mahasiswa.',
            'pengajuan.min' => 'Pilih minimal satu mahasiswa.',
        ]);

        $daftar = Pengajuan::with('user')
            ->whereIn('id', $data['pengajuan'])
            ->get();

        return $this->unduh($daftar);
    }

    private function unduh($daftar)
    {
        if (! class_exists(ZipArchive::class)) {
            abort(500, 'Fitur ZIP belum tersedia di server. Aktifkan ekstensi PHP Zip.');
        }

        $temp = tempnam(sys_get_temp_dir(), 'arsip');

        if ($temp === false) {
            abort(500, 'Tidak dapat membuat file ZIP.');
        }

        $zip = new ZipArchive;

        if ($zip->open($temp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Tidak dapat membuat file ZIP.');
        }

        $namaFolder = [];

        foreach ($daftar as $pengajuan) {
            $namaMahasiswa = $this->namaFolder($pengajuan->user->name, $pengajuan->id);
            $jumlahNama = $namaFolder[$namaMahasiswa] ?? 0;
            $namaFolder[$namaMahasiswa] = $jumlahNama + 1;

            if ($jumlahNama > 0) {
                $namaMahasiswa .= ' ('.$jumlahNama.')';
            }

            foreach (self::BERKAS as $label => $kolom) {
                $file = $pengajuan->{$kolom};

                if (! $file || ! Storage::disk('local')->exists($file)) {
                    continue;
                }

                $subfolder = $kolom === 'file_loa'
                    ? 'Surat Balasan'
                    : 'Berkas Pengajuan';

                $ekstensi = pathinfo($file, PATHINFO_EXTENSION);
                $namaFile = $ekstensi
                    ? $label.'.'.$ekstensi
                    : $label;

                $zip->addFromString(
                    $namaMahasiswa.'/'.$subfolder.'/'.$namaFile,
                    Storage::disk('local')->get($file)
                );
            }
        }

        $zip->close();

        $namaZip = 'arsip-mahasiswa-'.now()->format('Y-m-d-His').'.zip';

        return response()->download($temp, $namaZip)->deleteFileAfterSend(true);
    }

    private function namaFolder(string $nama, int $id): string
    {
        $nama = preg_replace('/[<>:"\/\\\\|?*]/', '-', $nama);
        $nama = trim(preg_replace('/\s+/', ' ', $nama) ?? '');

        return $nama !== '' ? $nama : 'Mahasiswa-'.$id;
    }
}
