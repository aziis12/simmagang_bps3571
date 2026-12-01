<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class TinjauanController extends Controller
{
    public function index(Request $request)
    {
        $saring = $request->query('saring', 'belum');

        $absensi = Absensi::ditandai()
            ->with('pengajuan.user')
            ->when($saring === 'belum', fn ($query) => $query->whereNull('tinjauan'))
            ->when(in_array($saring, ['diterima', 'ditolak']), fn ($query) => $query->where('tinjauan', $saring))
            ->latest('tanggal')
            ->latest('id')
            ->simplePaginate(20)
            ->withQueryString();

        return view('admin.tinjauan', compact('absensi', 'saring'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'pilih' => 'required|array',
            'pilih.*' => 'integer',
            'aksi' => 'required|in:terima,tolak,batal',
        ], [
            'pilih.required' => 'Centang minimal satu data.',
        ]);

        $daftar = Absensi::ditandai()->whereIn('id', $data['pilih'])->get();

        foreach ($daftar as $absen) {
            match ($data['aksi']) {
                'terima' => $absen->terima(),
                'tolak' => $absen->tolak(),
                'batal' => $absen->batalkan(),
            };
        }

        return back()->with('sukses', $daftar->count().' data absen diperbarui.');
    }
}