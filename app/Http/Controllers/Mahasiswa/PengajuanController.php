<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    private const BERKAS = [
        'surat' => 'file_surat',
        'cv' => 'file_cv',
        'proposal' => 'file_proposal',
        'projek' => 'file_rencana_projek',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $daftar = $user->pengajuan()->latest('id')->get();
        $alasan = $user->alasanTidakBisaMengajukan();

        return view('mahasiswa.pengajuan.index', compact('user', 'daftar', 'alasan'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        if ($user->alasanTidakBisaMengajukan()) {
            return redirect()->route('mahasiswa.pengajuan.index');
        }

        $profil = $user->profil;
        $bidang = UnitKerja::where('aktif', true)->get();

        return view('mahasiswa.pengajuan.form', compact('user', 'profil', 'bidang'));
    }

    public function unggah(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:surat,cv,proposal,projek',
            'file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $request->file('file')->storeAs('sementara/'.$request->user()->id, $request->jenis.'.pdf', 'local');

        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->alasanTidakBisaMengajukan()) {
            return redirect()->route('mahasiswa.pengajuan.index');
        }

        $periode = PeriodeMagang::where('aktif', true)->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nim' => ['required', 'string', 'max:30', Rule::unique('profil_mahasiswa')->ignore($user->id, 'user_id')],
            'no_hp' => 'required|string|max:20',
            'universitas' => 'required|string|max:150',
            'jurusan' => 'required|string|max:100',
            'semester' => 'nullable|integer|between:1,14',
            'alamat' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
        ]);

        $disk = Storage::disk('local');
        $folder = 'sementara/'.$user->id;

        if (! $disk->exists("$folder/surat.pdf") || ! $disk->exists("$folder/cv.pdf")) {
            return back()->withInput()->withErrors('Surat pengajuan dan CV wajib diunggah.');
        }

        $berkas = [];

        foreach (self::BERKAS as $jenis => $kolom) {
            if ($disk->exists("$folder/$jenis.pdf")) {
                $berkas[$kolom] = $jenis.'/'.Str::random(40).'.pdf';
                $disk->move("$folder/$jenis.pdf", $berkas[$kolom]);
            }
        }

        $pengajuan = DB::transaction(function () use ($user, $data, $periode, $berkas) {
            $user->update(['name' => $data['name']]);

            $user->profil()->updateOrCreate([], Arr::only($data, [
                'nim', 'no_hp', 'universitas', 'jurusan', 'semester', 'alamat',
            ]));

            return $user->pengajuan()->create([
                'periode_magang_id' => $periode->id,
                'unit_kerja_id' => $data['unit_kerja_id'] ?? null,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
            ] + $berkas);
        });

        Notifikasi::kirimKeAdmin(
            'Ada pengajuan baru',
            $user->name.' mengajukan magang.',
            route('admin.pengajuan.show', $pengajuan, false)
        );

        return redirect()->route('mahasiswa.pengajuan.index')->with('sukses', 'Pengajuan berhasil dikirim.');
    }

    public function berkas(Request $request, Pengajuan $pengajuan, string $jenis)
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);

        $file = $pengajuan->{self::BERKAS[$jenis]};

        abort_unless($file, 404);

        return Storage::disk('local')->response($file);
    }

    public function loa(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id && $pengajuan->status === 'diterima' && $pengajuan->file_loa, 404);

        return Storage::disk('local')->response($pengajuan->file_loa);
    }
}