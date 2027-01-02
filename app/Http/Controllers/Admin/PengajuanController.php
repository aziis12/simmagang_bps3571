<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pegawai;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    private const BERKAS = [
        'surat' => 'file_surat',
        'cv' => 'file_cv',
        'proposal' => 'file_proposal',
    ];

    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:diajukan,diproses,booking,cek_berkas,diterima,selesai,ditolak,hangus',
        ]);

        $status = $request->query('status') ?: null;
        $query = Pengajuan::with('user.profil')->latest('id');

        match ($status) {
            'selesai' => $query->where('status', 'diterima')->whereDate('tanggal_selesai', '<', today()),
            'diterima' => $query->where('status', 'diterima')->whereDate('tanggal_selesai', '>=', today()),
            null => null,
            default => $query->where('status', $status),
        };

        $daftar = $query->get();

        return view('admin.pengajuan.index', compact('daftar', 'status'));
    }

    public function show(Pengajuan $pengajuan)
    {
        if ($pengajuan->status === 'diajukan') {
            $pengajuan->update(['status' => 'diproses']);
        }

        $pegawai = Pegawai::where('aktif', true)
            ->when($pengajuan->pembimbing_id, fn ($q, $id) => $q->orWhere('id', $id))
            ->orderBy('nama')
            ->get();

        return view('admin.pengajuan.show', compact('pengajuan', 'pegawai'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        $boleh = match ($pengajuan->status) {
            'diajukan', 'diproses' => ['booking', 'tolak'],
            'booking' => ['perpanjang', 'tolak'],
            'cek_berkas' => ['terima', 'perbaiki', 'tolak'],
            'hangus' => ['perpanjang'],
            default => [],
        };

        abort_unless(in_array($request->aksi, $boleh), 403, 'Aksi ini tidak bisa dilakukan.');

        $request->validate([
            'batas_baru' => [
                'required_if:aksi,perpanjang', 'nullable', 'date',
                'after_or_equal:'.$pengajuan->batasPalingAwal()->toDateString(),
            ],
            'catatan_admin' => 'required_if:aksi,tolak,perbaiki|nullable|string|max:500',
            'pembimbing_id' => ['required_if:aksi,terima', 'nullable', Rule::exists('pegawai', 'id')->where('aktif', true)],
            'file_loa' => [
                Rule::requiredIf($request->aksi === 'terima'),
                'nullable', 'file', 'mimes:pdf', 'max:2048',
            ],
        ], [], ['batas_baru' => 'tanggal batas baru', 'catatan_admin' => 'catatan', 'file_loa' => 'surat LOA', 'pembimbing_id' => 'pembimbing']);

        // Booking baru atau menghidupkan yang hangus butuh kuota.
        // Magang periode lampau tidak memakai kuota.
        $butuhKuota = ($request->aksi === 'booking' || $pengajuan->status === 'hangus')
            && $pengajuan->tanggal_selesai->gte(today());

        if ($butuhKuota && $pengajuan->periode->penuh()) {
            return back()->withErrors(['aksi' => 'Kuota magang sudah penuh.']);
        }

        if ($pengajuan->status === 'hangus' && ! $pengajuan->user->bisaMengajukan()) {
            return back()->withErrors(['aksi' => 'Mahasiswa ini sudah punya pengajuan lain.']);
        }

        switch ($request->aksi) {
            case 'booking':
                $batas = today()->addDays(Pengajuan::HARI_BERKAS);
                $pengajuan->update(['status' => 'booking', 'batas_berkas' => $batas]);
                $judul = 'Kamu lolos seleksi magang';
                $isi = 'Unggah surat pengantar paling lambat '.$batas->translatedFormat('d F Y').'.';
                break;

            case 'perpanjang':
                $batas = Carbon::parse($request->batas_baru);
                $pengajuan->update(['status' => 'booking', 'batas_berkas' => $batas]);
                $judul = 'Batas unggah berkas diperpanjang';
                $isi = 'Kamu bisa mengunggah berkas sampai '.$batas->translatedFormat('d F Y').'.';
                break;

            case 'perbaiki':
                // Beri minimal 3 hari supaya tidak langsung hangus.
                $minimal = today()->addDays(3);
                $batas = $pengajuan->batas_berkas?->copy()->max($minimal) ?? $minimal;
                $pengajuan->update([
                    'status' => 'booking',
                    'batas_berkas' => $batas,
                    'catatan_admin' => $request->catatan_admin,
                ]);
                $judul = 'Berkas perlu diperbaiki';
                $isi = $request->catatan_admin;
                break;

            case 'terima':
                $pengajuan->update([
                    'status' => 'diterima',
                    'pembimbing_id' => $request->pembimbing_id,
                    'nama_pembimbing' => Pegawai::findOrFail($request->pembimbing_id)->nama,
                    'catatan_admin' => null,
                    'file_loa' => $request->file('file_loa')->store('loa', 'local'),
                ]);
                $judul = 'Hasil pengajuan magang: diterima';
                $isi = 'Pengajuan magang kamu sudah diterima. Surat LOA bisa diunduh di halaman Pengajuan.';
                break;

            default:
                $pengajuan->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan_admin]);
                $judul = 'Hasil pengajuan magang';
                $isi = $request->catatan_admin;
        }

        Notifikasi::kirim($pengajuan->user, $judul, $isi, route('mahasiswa.pengajuan.index', [], false), true);

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('sukses', 'Keputusan untuk '.$pengajuan->user->name.' tersimpan.');
    }

    public function berkas(Pengajuan $pengajuan, string $jenis)
    {
        $file = $pengajuan->{self::BERKAS[$jenis]};

        abort_unless($file, 404);

        return Storage::disk('local')->response($file);
    }

    public function loa(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->file_loa, 404);

        return Storage::disk('local')->response($pengajuan->file_loa);
    }

    /** Pilih atau ganti pembimbing peserta yang sudah diterima. */
    public function pembimbing(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->status === 'diterima', 403);
        abort_if($pengajuan->selesai(), 403, 'Arsip peserta selesai magang bersifat hanya-baca.');

        $data = $request->validate(
            ['pembimbing_id' => ['required', Rule::exists('pegawai', 'id')->where('aktif', true)]],
            [],
            ['pembimbing_id' => 'pembimbing']
        );

        $pengajuan->update($data + ['nama_pembimbing' => Pegawai::findOrFail($data['pembimbing_id'])->nama]);

        return back()->with('sukses', 'Pembimbing disimpan.');
    }
}