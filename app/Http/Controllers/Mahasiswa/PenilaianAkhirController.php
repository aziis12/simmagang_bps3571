<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenilaianAkhirController extends Controller
{
    public function index(Request $request)
    {
        $item = $request->user()->pengajuan()
            ->where('status', 'diterima')
            ->latest('id')
            ->first();

        abort_unless($item, 403, 'Penilaian akhir aktif setelah pengajuanmu diterima.');

        return view('mahasiswa.penilaian-akhir', compact('item'));
    }
}
