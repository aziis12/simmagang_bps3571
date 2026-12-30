<?php

namespace App\Http\Controllers;

use App\Mail\OtpEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Throwable;

class LupaPasswordController extends Controller
{
    public function formEmail()
    {
        return view('auth.lupa-password');
    }

    public function kirim(Request $request)
    {
        $email = $request->validate(['email' => 'required|email'])['email'];
        $user = User::where('email', $email)->first();

        if ($user && $user->role !== 'pembimbing') {
            $otp = (string) random_int(100000, 999999);

            Cache::put('otp:'.$email, Hash::make($otp), now()->addMinutes(10));
            RateLimiter::clear('salah-otp:'.$email);

            try {
                Mail::to($email)->send(new OtpEmail($otp));
            } catch (Throwable $e) {
                report($e);
            }
        }

        session(['email_reset' => $email]);

        return redirect()->route('lupa.otp')
            ->with('sukses', 'Kalau email terdaftar, kode OTP sudah dikirim.');
    }

    public function formOtp()
    {
        $email = session('email_reset');

        if (! $email) {
            return redirect()->route('lupa');
        }

        return view('auth.otp', compact('email'));
    }

    public function reset(Request $request)
    {
        $email = session('email_reset');

        if (! $email) {
            return redirect()->route('lupa');
        }

        $data = $request->validate([
            'otp' => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus 6 angka.',
        ]);

        if (RateLimiter::tooManyAttempts('salah-otp:'.$email, 5)) {
            return back()->withErrors(['otp' => 'Terlalu banyak salah. Minta kode baru.']);
        }

        $hash = Cache::get('otp:'.$email);

        if (! $hash || ! Hash::check($data['otp'], $hash)) {
            RateLimiter::hit('salah-otp:'.$email, 600);

            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        User::where('email', $email)->firstOrFail()->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        Cache::forget('otp:'.$email);
        RateLimiter::clear('salah-otp:'.$email);
        session()->forget('email_reset');

        return redirect()->route('login')
            ->with('sukses', 'Password berhasil diganti. Silakan masuk.');
    }
}