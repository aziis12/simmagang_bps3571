<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'lihat' => 'nullable|in:semua,sudah,belum,izin,ditinjau',
        ]);

        $tanggal = ($request->date('tanggal') ?? today())->startOfDay();
        $lihat = $request->query('lihat') ?: 'semua';
        $hariKerja = Absensi::hariKerja($tanggal);

        $peserta = Pengajuan::with(['user.profil', 'absensi' => fn ($query) => $query->whereDate('tanggal', $tanggal)])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->get()
            ->sortBy(fn ($item) => $item->user->name)
            ->values();

        $baris = $peserta->map(function ($item) use ($tanggal, $hariKerja) {
            $absen = $item->absensi->first();

            return (object) [
                'pengajuan' => $item,
                'absen' => $absen,
                'status' => $absen?->status ?? (! $hariKerja ? 'libur' : ($tanggal->lt(today()) ? 'alpa' : 'belum')),
            ];
        });

        $filter = [
            'sudah' => fn ($b) => $b->status === 'hadir',
            'belum' => fn ($b) => $hariKerja && ! $b->absen,
            'izin' => fn ($b) => in_array($b->status, ['sakit', 'izin']),
        ];

        $jumlah = collect($filter)->map(fn ($saring) => $baris->filter($saring)->count())->all();
        $jumlah['ditinjau'] = Absensi::ditandai()->whereNull('tinjauan')->count();

        $daftar = isset($filter[$lihat]) ? $baris->filter($filter[$lihat])->values() : $baris;

        $ditinjau = $lihat === 'ditinjau'
            ? Absensi::ditandai()
                ->whereNull('tinjauan')
                ->with('pengajuan.user')
                ->latest('tanggal')
                ->latest('id')
                ->get()
            : collect();

        return view('admin.absensi', compact(
            'tanggal', 'lihat', 'hariKerja', 'daftar', 'jumlah', 'ditinjau'
        ));
    }

    public function show(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima', 404);

        $bulanAwal = $pengajuan->tanggal_mulai->copy()->startOfMonth();
        $bulanAkhir = $pengajuan->tanggal_selesai->copy()->startOfMonth()->min(today()->copy()->startOfMonth());

        $pilihanBulan = $request->query('bulan');
        $bulan = $pilihanBulan
            ? Carbon::createFromFormat('!Y-m', $pilihanBulan)->startOfMonth()
            : $bulanAkhir->copy();

        if ($bulan->lt($bulanAwal)) {
            $bulan = $bulanAwal->copy();
        }

        if ($bulan->gt($bulanAkhir)) {
            $bulan = $bulanAkhir->copy();
        }

        $pengajuan->load(['user.profil', 'absensi']);

        $rekap = collect($pengajuan->rekapBulan($bulan));

        $ringkasan = [
            'hadir' => $rekap->where('status', 'hadir')->count(),
            'terlambat' => $rekap->where('masuk', 'terlambat')->count(),
            'pulang_cepat' => $rekap->where('pulang', 'cepat')->count(),
            'tanpa_pulang' => $rekap->where('pulang', 'tidak_absen')->count(),
            'sakit' => $rekap->where('status', 'sakit')->count(),
            'izin' => $rekap->where('status', 'izin')->count(),
            'alpa' => $rekap->where('status', 'alpa')->count(),
        ];

        $bisaUnduh = $pengajuan->tanggal_mulai->lte(today());

        return view('admin.absensi-peserta', compact(
            'pengajuan',
            'bulan',
            'bulanAwal',
            'bulanAkhir',
            'rekap',
            'ringkasan',
            'bisaUnduh'
        ));
    }

    public function tinjau(Request $request)
    {
        $data = $request->validate([
            'pilih' => 'required|array',
            'pilih.*' => 'integer',
            'aksi' => 'required|in:terima,tolak',
        ], [
            'pilih.required' => 'Centang minimal satu data.',
        ]);

        $daftar = Absensi::ditandai()
            ->whereNull('tinjauan')
            ->whereIn('id', $data['pilih'])
            ->get();

        foreach ($daftar as $absen) {
            match ($data['aksi']) {
                'terima' => $absen->terima(),
                'tolak' => $absen->tolak(),
            };
        }

        $hasil = $data['aksi'] === 'terima' ? 'diterima' : 'ditolak';

        foreach ($daftar->groupBy('pengajuan_id') as $kelompok) {
            $this->kabari($kelompok->first(), $kelompok->count().' data presensimu '.$hasil.' admin.');
        }

        return back()->with('sukses', $daftar->count().' data presensi diperbarui.');
    }

    public function tolak(Absensi $absensi)
    {
        abort_unless(in_array($absensi->status, ['sakit', 'izin']), 403);

        $absensi->tolak();
        $this->kabari($absensi, 'Keterangan tanggal '.$absensi->tanggal->format('d/m/Y').' ditolak.');

        return back()->with('sukses', 'Status diubah menjadi alpa.');
    }

    public function batal(Absensi $absensi)
    {
        abort_unless($absensi->tinjauan, 403);

        $absensi->batalkan();
        $this->kabari($absensi, 'Keputusan presensi tanggal '.$absensi->tanggal->format('d/m/Y').' dibatalkan.');

        return back()->with('sukses', 'Keputusan dibatalkan.');
    }

    public function bukti(Absensi $absensi)
    {
        abort_unless($absensi->file_bukti, 404);

        return Storage::disk('local')->response($absensi->file_bukti);
    }

    private function kabari(Absensi $absensi, string $isi)
    {
        $user = $absensi->pengajuan->user;
        $tujuan = $user->magangAktif() ? 'mahasiswa.absensi' : 'mahasiswa.dashboard';

        Notifikasi::kirim($user, 'Presensi ditinjau', $isi, route($tujuan, [], false));
    }
}