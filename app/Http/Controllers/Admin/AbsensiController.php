<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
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
            'lihat' => 'nullable|in:semua,sudah,belum,izin,terlambat',
            'cari' => 'nullable|string|max:100',
            'arsip' => 'nullable|boolean',
        ]);

        $tanggal = ($request->date('tanggal') ?? today())->startOfDay();
        $lihat = $request->query('lihat') ?: 'semua';
        $cari = trim((string) $request->query('cari'));
        $arsip = $request->boolean('arsip');
        $hariKerja = Absensi::hariKerja($tanggal);

        $baris = Pengajuan::with(['user.profil', 'absensi' => fn ($q) => $q->whereDate('tanggal', $tanggal)])
            ->where('status', 'diterima')
            ->when(
                $arsip,
                fn ($query) => $query->whereDate('tanggal_selesai', '<', today()),
                fn ($query) => $query->whereDate('tanggal_mulai', '<=', $tanggal)
                    ->whereDate('tanggal_selesai', '>=', $tanggal)
            )
            ->get()
            ->sortBy(fn ($item) => $item->user->name)
            ->values()
            ->map(function ($item) use ($tanggal, $hariKerja) {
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
            'terlambat' => fn ($b) => $b->absen?->status_masuk === 'terlambat',
        ];

        $jumlah = collect($filter)->map(fn ($saring) => $baris->filter($saring)->count())->all();
        $daftar = ! $arsip && isset($filter[$lihat]) ? $baris->filter($filter[$lihat]) : $baris;

        if ($cari !== '') {
            $daftar = $daftar->filter(fn ($b) => str_contains(
                mb_strtolower($b->pengajuan->user->name.' '.$b->pengajuan->user->profil?->universitas),
                mb_strtolower($cari)
            ));
        }

        return view('admin.absensi', compact('tanggal', 'lihat', 'cari', 'daftar', 'jumlah', 'arsip'));
    }

    public function show(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'status' => 'nullable|in:hadir,terlambat,cepat,sakit,izin,alpa',
        ]);

        abort_unless($pengajuan->status === 'diterima', 404);

        $bulanAwal = $pengajuan->tanggal_mulai->copy()->startOfMonth();
        $bulanAkhir = $pengajuan->tanggal_selesai->copy()->startOfMonth()->min(today()->copy()->startOfMonth());
        $bulan = $request->query('bulan')
            ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
            : $bulanAkhir->copy();

        if ($bulan->lt($bulanAwal)) {
            $bulan = $bulanAwal->copy();
        }

        if ($bulan->gt($bulanAkhir)) {
            $bulan = $bulanAkhir->copy();
        }

        $pengajuan->load(['user.profil', 'absensi']);
        $semua = collect($pengajuan->rekapBulan($bulan));

        $ringkasan = [
            'hadir' => $semua->where('status', 'hadir')->count(),
            'terlambat' => $semua->where('masuk', 'terlambat')->count(),
            'pulang_cepat' => $semua->where('pulang', 'cepat')->count(),
            'sakit' => $semua->where('status', 'sakit')->count(),
            'izin' => $semua->where('status', 'izin')->count(),
            'alpa' => $semua->where('status', 'alpa')->count(),
        ];

        $status = (string) $request->query('status');
        $rekap = match ($status) {
            '' => $semua,
            'terlambat' => $semua->where('masuk', 'terlambat'),
            'cepat' => $semua->where('pulang', 'cepat'),
            default => $semua->where('status', $status),
        };

        $bisaUnduh = $pengajuan->tanggal_mulai->lte(today());

        return view('admin.absensi-peserta', compact(
            'pengajuan', 'bulan', 'bulanAwal', 'bulanAkhir', 'rekap', 'ringkasan', 'bisaUnduh', 'status'
        ));
    }

    public function bukti(Absensi $absensi)
    {
        abort_unless($absensi->file_bukti, 404);

        return Storage::disk('local')->response($absensi->file_bukti);
    }
}