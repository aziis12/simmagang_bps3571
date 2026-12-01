<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
}