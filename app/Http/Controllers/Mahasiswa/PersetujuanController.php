<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PersetujuanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['setuju' => 'accepted']);

        $this->magang($request)->update(['setuju_lokasi_pada' => now()]);

        return back()->with('sukses', 'Persetujuan disimpan. Kamu bisa absen.');
    }

    public function destroy(Request $request)
    {
        $this->magang($request)->update(['setuju_lokasi_pada' => null]);

        return back()->with('sukses', 'Persetujuan lokasi sudah ditarik.');
    }

    private function magang(Request $request)
    {
        $pengajuan = $request->user()->magangAktif();

        abort_unless($pengajuan, 403, 'Kamu tidak sedang magang.');

        return $pengajuan;
    }
}