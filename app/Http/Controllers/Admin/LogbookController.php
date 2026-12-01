<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $logbook = Logbook::with(['pengajuan.user', 'pengajuan.absensi'])
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->latest('tanggal')
            ->latest('id')
            ->simplePaginate(20)
            ->withQueryString();

        return view('admin.logbook', compact('logbook', 'status'));
    }

    public function setujui(Request $request)
    {
        $data = $request->validate([
            'pilih' => 'required|array',
            'pilih.*' => 'integer',
        ]);

        $jumlah = Logbook::whereIn('id', $data['pilih'])
            ->where('status', '!=', 'disetujui')
            ->update(['status' => 'disetujui', 'catatan_admin' => null]);

        return back()->with('sukses', $jumlah.' logbook disetujui.');
    }

    public function perbaikan(Request $request, Logbook $logbook)
    {
        $data = $request->validate(['catatan_admin' => 'required|string|max:500']);

        $logbook->update($data + ['status' => 'perbaikan']);

        return back()->with('sukses', 'Permintaan perbaikan dikirim.');
    }
}