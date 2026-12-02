<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function edit()
    {
        if (auth()->user()->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.profil');
        }

        return view('auth.password');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed|different:password_lama',
        ]);

        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}