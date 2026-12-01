<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['tanggal' => 'nullable|date']);
        $tanggal = $request->date('tanggal') ?? today();

        $peserta = Pengajuan::with(['user', 'absensi' => fn ($query) => $query->whereDate('tanggal', $tanggal)])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->get();

        $hariKerja = Absensi::hariKerja($tanggal);

        return view('admin.absensi', compact('peserta', 'tanggal', 'hariKerja'));
    }

    public function tolak(Absensi $absensi)
    {
        abort_unless(in_array($absensi->status, ['sakit', 'izin']), 403);

        $absensi->tolak();

        return back()->with('sukses', 'Status diubah menjadi alpa.');
    }

    public function batal(Absensi $absensi)
    {
        abort_unless($absensi->tinjauan, 403);

        $absensi->batalkan();

        return back()->with('sukses', 'Keputusan dibatalkan.');
    }

    public function bukti(Absensi $absensi)
    {
        abort_unless($absensi->file_bukti, 404);

        return Storage::disk('local')->response($absensi->file_bukti);
    }
}