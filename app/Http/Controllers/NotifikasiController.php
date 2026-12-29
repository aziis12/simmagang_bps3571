<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesan;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $daftar = $request->user()->notifikasi()->latest()->latest('id')->simplePaginate(20);

        $request->user()->notifikasi()->whereNull('dibaca_pada')->update(['dibaca_pada' => now()]);

        return view('notifikasi', compact('daftar'));
    }

    public function buka(Request $request, Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 403);

        $notifikasi->update(['dibaca_pada' => $notifikasi->dibaca_pada ?? now()]);

        return redirect($notifikasi->link ?? route('notifikasi'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->notifikasi()->whereNull('dibaca_pada')->update(['dibaca_pada' => now()]);

        return back();
    }

    public function hitung(Request $request)
    {
        $data = Notifikasi::hitungBadge($request->user());
        $data['pesan'] = Pesan::ringkasanBaru($request->user());

        return response()->json($data);
    }
}