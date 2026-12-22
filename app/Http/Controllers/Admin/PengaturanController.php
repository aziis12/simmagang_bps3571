<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function edit()
    {
        $aturan = PeriodeMagang::where('aktif', true)->firstOrFail();
        $daftarLibur = HariLibur::orderBy('tanggal', 'desc')->get();

        return view('admin.pengaturan', compact('aturan', 'daftarLibur'));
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

    public function tambahLibur(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        HariLibur::updateOrCreate(
            ['tanggal' => $data['tanggal']],
            ['keterangan' => $data['keterangan'] ?? null]
        );

        return back()->with('sukses', 'Tanggal libur berhasil ditambahkan.');
    }

    public function hapusLibur(HariLibur $hariLibur)
    {
        $hariLibur->delete();

        return back()->with('sukses', 'Tanggal libur berhasil dihapus.');
    }
}