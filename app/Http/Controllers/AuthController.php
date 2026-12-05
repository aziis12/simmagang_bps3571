<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $ingat = $request->boolean('ingat');

        if (! Auth::attempt($data, $ingat)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email', 'ingat'));
        }

        $request->session()->regenerate();

        if ($ingat) {
            Cookie::queue('email_ingat', $data['email'], 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('email_ingat'));
        }

        return redirect()->route('dashboard');
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:150|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => Str::before($data['email'], '@'),
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')
            ->with('sukses', 'Akun berhasil dibuat. Data diri diisi saat kamu mengajukan magang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}