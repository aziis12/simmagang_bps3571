<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class BatalController extends Controller
{
    public function __invoke(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);

        $boleh = in_array($pengajuan->status, ['diajukan', 'diproses', 'booking', 'cek_berkas'])
            || ($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->gt(today()));

        abort_unless($boleh, 403, 'Pengajuan ini tidak bisa dibatalkan.');

        $data = $request->validate(
            ['alasan_batal' => 'required|string|max:255'],
            [],
            ['alasan_batal' => 'alasan batal']
        );

        $pengajuan->update($data + ['status' => 'dibatalkan', 'dibatalkan_pada' => now()]);

        Notifikasi::kirimKeAdmin(
            'Pengajuan dibatalkan',
            $request->user()->name.': '.$data['alasan_batal'],
            route('admin.pengajuan.show', $pengajuan, false),
            true
        );

        return back()->with('sukses', 'Pengajuan berhasil dibatalkan.');
    }
}