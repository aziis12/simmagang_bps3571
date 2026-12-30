<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use App\Models\JadwalWfa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/']]);

        $bulan = $request->query('bulan')
            ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
            : today()->startOfMonth();

        $awal = $bulan->toDateString();
        $akhir = $bulan->copy()->endOfMonth()->toDateString();

        $libur = HariLibur::whereDate('tanggal', '>=', $awal)
            ->whereDate('tanggal', '<=', $akhir)
            ->get()
            ->keyBy(fn ($item) => $item->tanggal->toDateString());

        $wfa = JadwalWfa::whereDate('tanggal_mulai', '>=', $awal)
            ->whereDate('tanggal_mulai', '<=', $akhir)
            ->get()
            ->keyBy(fn ($item) => $item->tanggal_mulai->toDateString());

        return view('admin.kalender', compact('bulan', 'libur', 'wfa'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|array',
            'tanggal.*' => 'date_format:Y-m-d',
            'aksi' => 'required|in:wfa,libur,hapus',
            'keterangan_libur' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Pilih tanggal di kalender dulu.',
        ]);

        foreach ($data['tanggal'] as $tanggal) {
            if ($data['aksi'] === 'wfa' && $tanggal < today()->toDateString()) {
                continue;
            }

            JadwalWfa::whereDate('tanggal_mulai', $tanggal)->delete();
            HariLibur::whereDate('tanggal', $tanggal)->delete();

            if ($data['aksi'] === 'wfa') {
                JadwalWfa::create([
                    'user_id' => $request->user()->id,
                    'tanggal_mulai' => $tanggal,
                    'tanggal_selesai' => $tanggal,
                    'keterangan' => 'WFA',
                ]);
            }

            if ($data['aksi'] === 'libur') {
                HariLibur::create([
                    'tanggal' => $tanggal,
                    'keterangan' => $data['keterangan_libur'] ?? null,
                ]);
            }
        }

        return back()->with('sukses', 'Kalender berhasil diperbarui.');
    }
}