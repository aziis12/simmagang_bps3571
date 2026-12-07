<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profil = $user->profil;

        return view('mahasiswa.profil', compact('user', 'profil'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nim' => ['required', 'string', 'max:30', Rule::unique('profil_mahasiswa')->ignore($user->id, 'user_id')],
            'universitas' => 'required|string|max:150',
            'jurusan' => 'required|string|max:100',
            'semester' => 'nullable|integer|between:1,14',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $user->update(['name' => $data['name']]);
        unset($data['name']);
        $user->profil()->updateOrCreate([], $data);

        return back()->with('sukses', 'Profil berhasil disimpan.');
    }

    public function foto(Request $request)
    {
        $request->validate([
            'foto' => [
                'bail', 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048',
                function ($atribut, $nilai, $gagal) {
                    $ukuran = @getimagesize($nilai->getRealPath());

                    if (! $ukuran || ! $ukuran[0] || ! $ukuran[1]) {
                        return $gagal('Foto tidak bisa dibaca.');
                    }

                    $rasio = $ukuran[0] / $ukuran[1];

                    if ($rasio < 0.6 || $rasio > 0.8) {
                        return $gagal('Foto harus tegak dengan rasio 3x4 atau 4x6.');
                    }

                    if ($ukuran[0] < 200) {
                        return $gagal('Foto terlalu kecil, minimal lebar 200 px.');
                    }
                },
            ],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $user = $request->user();
        $lama = $user->foto;

        $user->update(['foto' => $request->file('foto')->store('foto', 'public')]);

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('sukses', 'Foto profil berhasil disimpan.');
    }

    public function hapusFoto(Request $request)
    {
        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
            $user->update(['foto' => null]);
        }

        return back()->with('sukses', 'Foto profil dihapus.');
    }
}