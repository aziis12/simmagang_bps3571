<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'saring' => 'nullable|in:semua,menunggu,perbaikan',
        ]);

        $saring = $request->query('saring') ?: 'semua';

        $baris = Pengajuan::with(['user.profil', 'logbook'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->get()
            ->sortBy(fn ($item) => $item->user->name)
            ->values()
            ->map(fn ($item) => (object) [
                'pengajuan' => $item,
                'total' => $item->logbook->count(),
                'menunggu' => $item->logbook->where('status', 'menunggu')->count(),
                'perbaikan' => $item->logbook->where('status', 'perbaikan')->count(),
                'disetujui' => $item->logbook->where('status', 'disetujui')->count(),
            ]);

        $jumlah = [
            'semua' => $baris->count(),
            'menunggu' => $baris->where('menunggu', '>', 0)->count(),
            'perbaikan' => $baris->where('perbaikan', '>', 0)->count(),
        ];

        $daftar = match ($saring) {
            'menunggu' => $baris->where('menunggu', '>', 0)->values(),
            'perbaikan' => $baris->where('perbaikan', '>', 0)->values(),
            default => $baris,
        };

        return view('admin.logbook', compact('daftar', 'saring', 'jumlah'));
    }

    public function show(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'status' => 'nullable|in:menunggu,perbaikan,disetujui,semua',
            'bulan' => ['nullable', 'regex:/^20\d{2}-(0[1-9]|1[0-2])$/'],
        ]);

        abort_unless($pengajuan->status === 'diterima' && $pengajuan->tanggal_mulai->lte(today()), 404);

        $status = $request->query('status') ?: 'semua';
        $bulan = $request->query('bulan') ?: null;

        $pengajuan->load(['user.profil', 'absensi', 'logbook']);

        $jumlah = [
            'semua' => $pengajuan->logbook->count(),
            'menunggu' => $pengajuan->logbook->where('status', 'menunggu')->count(),
            'perbaikan' => $pengajuan->logbook->where('status', 'perbaikan')->count(),
            'disetujui' => $pengajuan->logbook->where('status', 'disetujui')->count(),
        ];

        $logbook = $pengajuan->logbook()
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($bulan, function ($query) use ($bulan) {
                $awal = Carbon::createFromFormat('!Y-m', $bulan)->startOfMonth();

                $query->whereBetween('tanggal', [
                    $awal->toDateString(),
                    $awal->copy()->endOfMonth()->toDateString(),
                ]);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $kelompok = $logbook
            ->groupBy(fn ($item) => $item->tanggal->copy()->startOfWeek()->toDateString())
            ->map(function ($isi, $awalTeks) {
                $awal = Carbon::createFromFormat('!Y-m-d', $awalTeks);

                return (object) [
                    'awal' => $awal,
                    'akhir' => $awal->copy()->addDays(4),
                    'isi' => $isi->sortBy('tanggal')->values(),
                    'menunggu' => $isi->where('status', 'menunggu')->count(),
                ];
            })
            ->values();

        return view('admin.logbook-peserta', compact('pengajuan', 'kelompok', 'status', 'bulan', 'jumlah'));
    }

    public function setujui(Logbook $logbook)
    {
        $logbook->update(['status' => 'disetujui', 'catatan_admin' => null]);

        $this->kabari(
            $logbook->pengajuan,
            'Logbook disetujui',
            'Logbook tanggal '.$logbook->tanggal->format('d/m/Y').' disetujui.'
        );

        return back()->with('sukses', 'Logbook disetujui.');
    }

    public function setujuiMinggu(Request $request)
    {
        $data = $request->validate([
            'pengajuan_id' => 'required|exists:pengajuan,id',
            'minggu' => 'required|date_format:Y-m-d',
        ]);

        $awal = Carbon::createFromFormat('!Y-m-d', $data['minggu'])->startOfWeek();
        $akhir = $awal->copy()->endOfWeek();

        $jumlah = Logbook::where('pengajuan_id', $data['pengajuan_id'])
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->where('status', 'menunggu')
            ->update(['status' => 'disetujui', 'catatan_admin' => null]);

        if ($jumlah) {
            $this->kabari(Pengajuan::find($data['pengajuan_id']), 'Logbook disetujui', $jumlah.' logbook kamu disetujui.');
        }

        return back()->with('sukses', $jumlah.' logbook minggu ini disetujui.');
    }

    public function perbaikan(Request $request, Logbook $logbook)
    {
        $data = $request->validate(['catatan_admin' => 'required|string|max:500']);

        $logbook->update($data + ['status' => 'perbaikan']);

        $this->kabari($logbook->pengajuan, 'Logbook perlu diperbaiki', $data['catatan_admin']);

        return back()->with('sukses', 'Permintaan perbaikan dikirim.');
    }

    private function kabari(Pengajuan $pengajuan, string $judul, string $isi)
    {
        Notifikasi::kirim($pengajuan->user, $judul, $isi, route('mahasiswa.logbook', [], false));
    }
}