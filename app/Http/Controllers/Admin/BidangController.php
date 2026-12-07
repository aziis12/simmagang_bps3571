<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BidangController extends Controller
{
    public function index()
    {
        $daftar = UnitKerja::withCount('pengajuan')->orderBy('nama')->get();

        return view('admin.bidang', compact('daftar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:unit_kerja',
            'deskripsi' => 'nullable|string|max:300',
        ], [], ['deskripsi' => 'deskripsi']);

        UnitKerja::create($data);

        return back()->with('sukses', 'Bidang berhasil ditambahkan.');
    }

    public function update(Request $request, UnitKerja $bidang)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('unit_kerja')->ignore($bidang)],
            'deskripsi' => 'nullable|string|max:300',
        ], [], ['deskripsi' => 'deskripsi']);

        $data['aktif'] = $request->boolean('aktif');
        $bidang->update($data);

        return back()->with('sukses', 'Bidang berhasil disimpan.');
    }

    public function destroy(UnitKerja $bidang)
    {
        if ($bidang->pengajuan()->exists()) {
            return back()->withErrors([
                'nama' => 'Bidang "'.$bidang->nama.'" sudah dipakai pengajuan, jadi tidak bisa dihapus. Nonaktifkan saja.',
            ]);
        }

        $bidang->delete();

        return back()->with('sukses', 'Bidang berhasil dihapus.');
    }
}