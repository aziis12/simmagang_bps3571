<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $daftar = Pegawai::withCount('logbook')->orderByDesc('aktif')->orderBy('nama')->get();

        return view('admin.pegawai', compact('daftar'));
    }

    public function simpan(Request $request)
    {
        Pegawai::create($request->validate(['nama' => 'required|string|max:100|unique:pegawai,nama']));

        return back()->with('sukses', 'Pegawai ditambahkan.');
    }

    public function ubah(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:pegawai,nama,'.$pegawai->id,
            'aktif' => 'required|boolean',
        ]);

        $pegawai->update($data);
        $pegawai->bimbingan()->update(['nama_pembimbing' => $pegawai->nama]);

        return back()->with('sukses', 'Data pegawai disimpan.');
    }

    public function hapus(Pegawai $pegawai)
    {
        // Pegawai yang sudah dipakai di logbook hanya dinonaktifkan, supaya namanya tetap ada di rekap.
        if ($pegawai->logbook()->exists()
            || $pegawai->bimbingan()->exists()
            || Penilaian::where('pegawai_id', $pegawai->id)->exists()) {
            $pegawai->update(['aktif' => false]);

            return back()->with('sukses', 'Pegawai dinonaktifkan karena sudah dipakai di logbook atau pembimbingan.');
        }

        $pegawai->delete();

        return back()->with('sukses', 'Pegawai dihapus.');
    }
}