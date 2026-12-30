<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KebutuhanMagang;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['tahun' => ['nullable', 'regex:/^20\d{2}$/']]);

        $tahun = (int) ($request->query('tahun') ?: today()->year);
        $awalTahun = Carbon::create($tahun, 1, 1);
        $akhirTahun = Carbon::create($tahun, 12, 31);

        $semua = Pengajuan::with('user.profil')->orderBy('tanggal_mulai')->get();
        $bulanDepan = today()->startOfMonth()->addMonth();
        $bulan = collect(range(0, 11))->map(fn ($i) => $awalTahun->copy()->addMonths($i));

        // Setiap pengajuan diberi label kelompok, dipakai untuk menyaring daftar.
        $daftar = $semua->map(function ($p) use ($bulan, $bulanDepan, $awalTahun, $akhirTahun) {
            $grup = [];

            if (in_array($p->status, ['diajukan', 'diproses'])) {
                $grup[] = 'menunggu';
            }

            if (in_array($p->status, ['booking', 'cek_berkas'])) {
                $grup[] = 'booking';
            }

            if ($p->status === 'diterima') {
                if ($p->selesai()) {
                    $grup[] = 'tamat';
                } elseif ($p->tanggal_mulai->gt(today())) {
                    $grup[] = 'booking';
                } else {
                    $grup[] = 'aktif';

                    if ($p->tanggal_selesai->lte($bulanDepan->copy()->endOfMonth())) {
                        $grup[] = 'hampir';
                    }
                }
            }

            if (in_array($p->status, ['dibatalkan', 'hangus'])) {
                $grup[] = 'batal';
            }

            if ($p->status === 'ditolak') {
                $grup[] = 'tolak';
            }

            // Di luar tahun yang dipilih, hanya yang masih menunggu konfirmasi yang tetap tampil.
            if ($p->tanggal_mulai->gt($akhirTahun) || $p->tanggal_selesai->lt($awalTahun)) {
                $grup = array_values(array_intersect($grup, ['menunggu']));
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

        // Hitungan bulan depan tidak bergantung pada tahun yang dipilih.
        $diBulanDepan = $semua->filter(fn ($p) => $p->tanggal_mulai->lte($bulanDepan->copy()->endOfMonth())
            && $p->tanggal_selesai->gte($bulanDepan));

        return view('admin.dashboard', [
            'tahun' => $tahun,
            'daftar' => $daftar,
            'grafik' => $grafik,
            'jumlah' => collect(['menunggu', 'booking', 'aktif', 'hampir', 'tamat', 'batal', 'tolak'])
                ->mapWithKeys(fn ($k) => [$k => $isi($k)->count()]),
            'belumBerkas' => $isi('booking')->filter(fn ($x) => $x->p->status === 'booking')->count(),
            'bulanDepan' => $bulanDepan,
            'diterimaDepan' => $diBulanDepan->where('status', 'diterima')->count(),
            'bookingDepan' => $diBulanDepan->whereIn('status', ['booking', 'cek_berkas'])->count(),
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