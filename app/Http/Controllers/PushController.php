<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\PushLangganan;
use Illuminate\Http\Request;

class PushController extends Controller
{
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'endpoint' => 'required|url|max:1000',
            'keys.p256dh' => 'required|string|max:255',
            'keys.auth' => 'required|string|max:255',
            'contentEncoding' => 'nullable|in:aesgcm,aes128gcm',
        ]);

        PushLangganan::updateOrCreate(
            ['endpoint_hash' => hash('sha256', $data['endpoint'])],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function uji(Request $request)
    {
        Notifikasi::kirim(
            $request->user(),
            'Tes notifikasi',
            'Kalau kamu melihat ini, notifikasi sudah berfungsi.',
            route('notifikasi', [], false)
        );

        return back()->with('sukses', 'Hasil tes: '.PushLangganan::$hasil);
    }
}