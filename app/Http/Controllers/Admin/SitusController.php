<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Situs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SitusController extends Controller
{
    public function edit()
    {
        return view('admin.tampilan');
    }

    public function teks(Request $request)
    {
        $data = $request->validate([
            'hero_judul' => 'nullable|string|max:120',
            'hero_deskripsi' => 'nullable|string|max:400',
            'tentang_judul' => 'nullable|string|max:100',
            'tentang_isi' => 'nullable|string|max:1500',
            'alamat' => 'nullable|string|max:200',
            'telepon' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'pengumuman' => 'nullable|string|max:300',
        ], [], [
            'hero_judul' => 'judul banner',
            'hero_deskripsi' => 'deskripsi banner',
            'tentang_judul' => 'judul tentang',
            'tentang_isi' => 'isi tentang',
            'alamat' => 'alamat',
            'telepon' => 'telepon',
            'website' => 'website',
            'pengumuman' => 'pengumuman',
        ]);

        foreach ($data as $kunci => $nilai) {
            Situs::simpan($kunci, $nilai);
        }

        return back()->with('sukses', 'Teks tampilan berhasil disimpan.');
    }

    public function unggah(Request $request, string $kunci)
    {
        abort_unless(isset(Situs::GAMBAR[$kunci]), 404);

        $request->validate(['gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'], [
            'gambar.required' => 'Pilih gambar terlebih dahulu.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max' => 'Gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $lama = Situs::semua()[$kunci] ?? null;
        $baru = $request->file('gambar')->store('situs', 'public');

        Situs::simpan($kunci, $baru);

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('sukses', Situs::GAMBAR[$kunci][0].' berhasil diganti.');
    }

    public function hapus(string $kunci)
    {
        abort_unless(isset(Situs::GAMBAR[$kunci]), 404);

        $lama = Situs::semua()[$kunci] ?? null;

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        Situs::simpan($kunci, null);

        return back()->with('sukses', Situs::GAMBAR[$kunci][0].' dikembalikan ke bawaan.');
    }
}