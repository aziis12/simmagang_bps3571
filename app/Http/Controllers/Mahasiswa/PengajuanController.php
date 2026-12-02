<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $daftar = $user->pengajuan()->latest('id')->get();

        return view('mahasiswa.pengajuan.index', compact('user', 'daftar'));
    }

    public function create(Request $request)
    {
        if (! $request->user()->bisaMengajukan()) {
            return redirect()->route('mahasiswa.pengajuan.index');
        }

        $pengajuan = null;
        $bidang = UnitKerja::where('aktif', true)->get();

        return view('mahasiswa.pengajuan.form', compact('pengajuan', 'bidang'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->bisaMengajukan(), 403);

        $data = $this->validasi($request, 'required');
        $data['file_surat'] = $request->file('file_surat')->store('surat', 'local');
        $data['file_cv'] = $request->file('file_cv')->store('cv', 'local');
        $data['periode_magang_id'] = PeriodeMagang::where('aktif', true)->firstOrFail()->id;

        $pengajuan = $request->user()->pengajuan()->create($data);

        Notifikasi::kirimKeAdmin(
            'Ada pengajuan baru',
            $request->user()->name.' mengajukan magang.',
            route('admin.pengajuan.show', $pengajuan, false)
        );

        return redirect()->route('mahasiswa.pengajuan.index')->with('sukses', 'Pengajuan berhasil dikirim.');
    }

    public function edit(Request $request, Pengajuan $pengajuan)
    {
        $this->cekRevisi($request, $pengajuan);

        $bidang = UnitKerja::where('aktif', true)->get();

        return view('mahasiswa.pengajuan.form', compact('pengajuan', 'bidang'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        $this->cekRevisi($request, $pengajuan);

        $data = $this->validasi($request, 'nullable');

        if ($request->hasFile('file_surat')) {
            Storage::disk('local')->delete($pengajuan->file_surat);
            $data['file_surat'] = $request->file('file_surat')->store('surat', 'local');
        }

        if ($request->hasFile('file_cv')) {
            Storage::disk('local')->delete($pengajuan->file_cv);
            $data['file_cv'] = $request->file('file_cv')->store('cv', 'local');
        }

        $data['status'] = 'diajukan';
        $pengajuan->update($data);

        Notifikasi::kirimKeAdmin(
            'Pengajuan sudah diperbaiki',
            $request->user()->name.' mengirim perbaikan pengajuan.',
            route('admin.pengajuan.show', $pengajuan, false)
        );

        return redirect()->route('mahasiswa.pengajuan.index')->with('sukses', 'Perbaikan berhasil dikirim.');
    }

    public function berkas(Request $request, Pengajuan $pengajuan, string $jenis)
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);

        $file = $jenis === 'surat' ? $pengajuan->file_surat : $pengajuan->file_cv;

        return Storage::disk('local')->response($file);
    }

    public function loa(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id && $pengajuan->status === 'diterima' && $pengajuan->file_loa, 404);

        return Storage::disk('local')->response($pengajuan->file_loa);
    }

    private function validasi(Request $request, string $aturanFile)
    {
        return $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'file_surat' => "$aturanFile|file|mimes:pdf|max:2048",
            'file_cv' => "$aturanFile|file|mimes:pdf|max:2048",
        ]);
    }

    private function cekRevisi(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);
        abort_unless($pengajuan->status === 'revisi', 403);
    }
}