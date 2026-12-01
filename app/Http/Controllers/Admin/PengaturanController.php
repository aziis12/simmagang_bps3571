<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function edit()
    {
        $aturan = PeriodeMagang::where('aktif', true)->firstOrFail();

        return view('admin.pengaturan', compact('aturan'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'kuota' => 'nullable|integer|min:1|max:1000',
            'batas_masuk' => 'required|date_format:H:i',
            'buka_pulang' => 'required|date_format:H:i|after:batas_masuk',
            'buka_logbook' => 'required|date_format:H:i',
            'radius_meter' => 'required|integer|min:10|max:5000',
            'toleransi_meter' => 'required|integer|min:0|max:5000',
        ]);

        PeriodeMagang::where('aktif', true)->firstOrFail()->update($data);

        return back()->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}