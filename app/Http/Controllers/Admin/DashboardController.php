<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KebutuhanMagang;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $semua = Pengajuan::with('user.profil')->orderBy('tanggal_mulai')->get();
        $bulanIni = today()->startOfMonth();
        $bulanDepan = $bulanIni->copy()->addMonth();
        $bulan = collect(range(0, 5))->map(fn ($i) => $bulanIni->copy()->addMonths($i));

        // Setiap pengajuan diberi label kelompok, dipakai untuk menyaring daftar.
        $daftar = $semua->map(function ($p) use ($bulan, $bulanDepan) {
            $grup = [];

            if ($p->status === 'diterima') {
                if ($p->selesai()) {
                    $grup[] = 'tamat';
                } else {
                    if ($p->tanggal_mulai->lte(today())) {
                        $grup[] = 'aktif';
                    }

                    if ($p->tanggal_selesai->lte($bulanDepan->copy()->endOfMonth())) {
                        $grup[] = 'hampir';
                    }
                }
            }

            if (in_array($p->status, ['booking', 'cek_berkas'])) {
                $grup[] = 'booking';
            }

            $gugur = $p->status === 'dibatalkan'
                || (in_array($p->status, ['hangus', 'ditolak']) && $p->batas_berkas);

            if ($gugur && $p->updated_at->gte(today()->subMonths(3))) {
                $grup[] = 'batal';
            }

            if (in_array($p->status, ['diterima', 'booking', 'cek_berkas'])) {
                foreach ($bulan as $i => $b) {
                    if ($p->tanggal_mulai->lte($b->copy()->endOfMonth()) && $p->tanggal_selesai->gte($b)) {
                        $grup[] = 'bulan'.$i;
                    }
                }
            }

            return (object) ['p' => $p, 'grup' => $grup];
        })->filter(fn ($item) => $item->grup)->values();

        $isi = fn ($kunci) => $daftar->filter(fn ($item) => in_array($kunci, $item->grup));

        $grafik = $bulan->map(fn ($b, $i) => [
            'bulan' => $b,
            'diterima' => $isi('bulan'.$i)->filter(fn ($x) => $x->p->status === 'diterima')->count(),
            'booking' => $isi('bulan'.$i)->filter(fn ($x) => $x->p->status !== 'diterima')->count(),
        ]);

        return view('admin.dashboard', [
            'daftar' => $daftar,
            'grafik' => $grafik,
            'jumlah' => collect(['aktif', 'booking', 'hampir', 'tamat', 'batal'])
                ->mapWithKeys(fn ($k) => [$k => $isi($k)->count()]),
            'belumBerkas' => $semua->where('status', 'booking')->count(),
            'bulanDepan' => $bulanDepan,
            'butuh' => KebutuhanMagang::masihButuh($bulanDepan),
        ]);
    }

    public function kebutuhan(Request $request)
    {
        $data = $request->validate([
            'bulan' => ['required', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'butuh' => 'required|boolean',
        ]);

        KebutuhanMagang::updateOrCreate(['bulan' => $data['bulan']], ['butuh' => $data['butuh']]);

        return back()->with('sukses', 'Kebutuhan peserta tersimpan.');
    }
}