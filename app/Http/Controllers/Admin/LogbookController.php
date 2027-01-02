<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'cari' => 'nullable|string|max:100',
            'tingkat' => 'nullable|in:Rajin,Cukup,Kurang,Belum dinilai',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'arsip' => 'nullable|boolean',
        ]);

        $bulan = $request->query('bulan')
            ? Carbon::createFromFormat('!Y-m', $request->query('bulan'))
            : today()->startOfMonth();
        $cari = trim((string) $request->query('cari'));
        $tingkat = (string) $request->query('tingkat');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $arsip = $request->boolean('arsip');

        if ($arsip) {
            $daftar = Pengajuan::with('user.profil')
                ->where('status', 'diterima')
                ->whereDate('tanggal_selesai', '<', today())
                ->get()
                ->sortBy(fn ($item) => $item->user->name)
                ->filter(fn ($item) => $cari === '' || str_contains(
                    mb_strtolower($item->user->name.' '.$item->user->profil?->universitas),
                    mb_strtolower($cari)
                ))
                ->values();
        } else {
            $daftar = Pengajuan::pesertaBulan($bulan)
                ->map(fn ($item) => (object) [
                    'pengajuan' => $item,
                    'ringkasan' => $item->ringkasanLogbook($bulan),
                ])
                ->filter(fn ($d) => (! $dari && ! $sampai || $d->pengajuan->logbookBulan($bulan)->contains(
                    fn ($item) => (! $dari || $item->tanggal->toDateString() >= $dari)
                        && (! $sampai || $item->tanggal->toDateString() <= $sampai)
                )) && ($cari === '' || str_contains(
                    mb_strtolower($d->pengajuan->user->name.' '.$d->pengajuan->user->profil?->universitas),
                    mb_strtolower($cari)
                )) && ($tingkat === '' || $d->ringkasan['label'] === $tingkat));
        }

        return view('admin.logbook', compact('daftar', 'bulan', 'cari', 'tingkat', 'dari', 'sampai', 'arsip'));
    }

    public function show(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
            'pegawai' => 'nullable|integer',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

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

        $pengajuan->load(['user.profil', 'absensi', 'logbook.pegawai']);

        $ringkasan = $pengajuan->ringkasanLogbook($bulan);
        $logbook = $pengajuan->logbookBulan($bulan);
        $daftarPegawai = $logbook->pluck('pegawai')->filter()->unique('id')->sortBy('nama');
        $pegawai = (int) $request->query('pegawai');

        $harian = $logbook
            ->when($request->query('dari'), fn ($isi, $tanggal) => $isi->filter(
                fn ($item) => $item->tanggal->toDateString() >= $tanggal
            ))
            ->when($request->query('sampai'), fn ($isi, $tanggal) => $isi->filter(
                fn ($item) => $item->tanggal->toDateString() <= $tanggal
            ))
            ->when($pegawai === -1, fn ($isi) => $isi->whereNull('pegawai_id'))
            ->when($pegawai > 0, fn ($isi) => $isi->where('pegawai_id', $pegawai))
            ->groupBy(fn ($item) => $item->tanggal->toDateString())
            ->sortKeysDesc();

        return view('admin.logbook-peserta', compact(
            'pengajuan', 'harian', 'logbook', 'bulan', 'bulanAwal', 'bulanAkhir', 'ringkasan', 'daftarPegawai', 'pegawai'
        ));
    }
}