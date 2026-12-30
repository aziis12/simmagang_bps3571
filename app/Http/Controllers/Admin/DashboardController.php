<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\KebutuhanMagang;
use App\Models\Logbook;
use App\Models\Pengajuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $aturanBulan = ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'];
        $request->validate(['dari' => $aturanBulan, 'sampai' => $aturanBulan, 'bulan' => $aturanBulan]);

        $jumlahMahasiswa = User::where('role', 'mahasiswa')->count();
        $menunggu = Pengajuan::whereIn('status', ['diajukan', 'diproses', 'cek_berkas'])->count();

        $peserta = Pengajuan::with(['absensi' => fn ($query) => $query->whereDate('tanggal', today())])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->get();

        $aktif = $peserta->count();
        $hariKerja = Absensi::hariKerja(today());
        $liburHariIni = HariLibur::whereDate('tanggal', today())->first();
        $hariIni = $peserta->countBy(fn ($item) => $item->absensi->first()?->status ?? 'belum');
        $terlambat = $peserta
            ->filter(fn ($item) => $item->absensi->first()?->status === 'hadir'
                && $item->absensi->first()?->status_masuk === 'terlambat')
            ->count();

        $logbookJumlah = Logbook::count();
        $mahasiswaBaru = User::with('profil')->where('role', 'mahasiswa')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'jumlahMahasiswa', 'menunggu', 'aktif', 'hariKerja', 'hariIni', 'terlambat',
            'logbookJumlah', 'mahasiswaBaru', 'liburHariIni'
        ) + $this->monitoring($request));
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

    private function monitoring(Request $request): array
    {
        $baca = fn ($kunci, $bawaan) => $request->query($kunci)
            ? Carbon::createFromFormat('!Y-m', $request->query($kunci))
            : $bawaan;

        $dari = $baca('dari', today()->startOfMonth());
        $sampai = $baca('sampai', $dari->copy()->addMonths(6));

        // Paling banyak 12 bulan supaya grafik tetap terbaca.
        $sampai = $sampai->max($dari)->min($dari->copy()->addMonths(11))->copy();
        $dipilih = $baca('bulan', today()->startOfMonth()->addMonth());

        $semua = Pengajuan::with('user.profil')
            ->whereIn('status', ['diajukan', 'diproses', 'booking', 'cek_berkas', 'diterima'])
            ->orderBy('tanggal_mulai')
            ->get();

        // Pengajuan yang rentang magangnya menyentuh $awal s.d. $akhir.
        $dalam = fn ($awal, $akhir) => $semua->filter(
            fn ($p) => $p->tanggal_mulai->lte($akhir->copy()->endOfMonth()) && $p->tanggal_selesai->gte($awal)
        );

        $hitung = fn ($daftar) => [
            'diterima' => $daftar->where('status', 'diterima')->unique('user_id')->count(),
            'booking' => $daftar->whereIn('status', ['booking', 'cek_berkas'])->unique('user_id')->count(),
            'menunggu' => $daftar->whereIn('status', ['diajukan', 'diproses'])->unique('user_id')->count(),
        ];

        $keputusan = KebutuhanMagang::pluck('butuh', 'bulan');
        $grafik = [];

        for ($b = $dari->copy(); $b->lte($sampai); $b->addMonth()) {
            $grafik[] = $hitung($dalam($b, $b)) + [
                'bulan' => $b->copy(),
                'butuh' => (bool) ($keputusan[$b->format('Y-m')] ?? true),
            ];
        }

        $daftarBulan = $dalam($dipilih, $dipilih)
            ->whereIn('status', ['diterima', 'booking', 'cek_berkas'])
            ->values();

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'dipilih' => $dipilih,
            'grafik' => $grafik,
            'total' => $hitung($dalam($dari, $sampai)),
            'daftarBulan' => $daftarBulan,
            'mulaiBulan' => $daftarBulan->filter(fn ($p) => $p->tanggal_mulai->isSameMonth($dipilih))->count(),
            'selesaiBulan' => $daftarBulan->filter(fn ($p) => $p->tanggal_selesai->isSameMonth($dipilih))->count(),
        ];
    }
}