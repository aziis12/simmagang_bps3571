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
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    private const BERKAS = [
        'surat' => 'file_surat',
        'cv' => 'file_cv',
        'proposal' => 'file_proposal',
    ];

    private const SESI = 'berkas_sementara';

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
        $sementara = collect($this->berkasSementara())->map(fn ($item) => $item['nama'])->all();

        return view('mahasiswa.pengajuan.form', compact('user', 'profil', 'bidang', 'sementara'));
    }

    /** Unggah satu berkas langsung saat dipilih (dipanggil lewat JS). */
    public function unggahSementara(Request $request)
    {
        abort_if($request->user()->alasanTidakBisaMengajukan(), 403);

        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(self::BERKAS))],
            'file' => 'required|file|mimes:pdf|max:2048',
        ], [], ['file' => 'berkas']);

        $daftar = $this->berkasSementara();
        $jenis = $data['jenis'];

        if (isset($daftar[$jenis])) {
            Storage::disk('local')->delete($daftar[$jenis]['path']);
        }

        $file = $request->file('file');

        $daftar[$jenis] = [
            'path' => $file->store('sementara', 'local'),
            'nama' => $file->getClientOriginalName(),
        ];

        session([self::SESI => $daftar]);

        return response()->json(['nama' => $daftar[$jenis]['nama']]);
    }

    /** Hapus satu berkas sementara. */
    public function hapusSementara(Request $request, string $jenis)
    {
        $daftar = $this->berkasSementara();

        if (isset($daftar[$jenis])) {
            Storage::disk('local')->delete($daftar[$jenis]['path']);
            unset($daftar[$jenis]);
        }

        session([self::SESI => $daftar]);

        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->alasanTidakBisaMengajukan()) {
            return redirect()->route('mahasiswa.pengajuan.index');
        }

        $periode = PeriodeMagang::where('aktif', true)->firstOrFail();
        $sementara = $this->berkasSementara();

        // Berkas sudah diunggah lewat JS, jadi cek keberadaannya di sini supaya
        // pesan eror berkas muncul bersamaan dengan eror isian lain.
        $request->merge([
            'file_surat' => $sementara['surat']['nama'] ?? null,
            'file_cv' => $sementara['cv']['nama'] ?? null,
        ]);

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
            'file_surat' => 'required',
            'file_cv' => 'required',
            'deskripsi_projek' => 'nullable|string|max:2000',
        ], [
            'file_surat.required' => 'Surat pengajuan belum diunggah.',
            'file_cv.required' => 'CV belum diunggah.',
        ], ['deskripsi_projek' => 'rencana mini projek']);

        $path = [];

        foreach (self::BERKAS as $jenis => $kolom) {
            $path[$kolom] = isset($sementara[$jenis])
                ? $this->salinKeFinal($sementara[$jenis]['path'], $jenis)
                : null;
        }

        $pengajuan = DB::transaction(function () use ($user, $data, $periode, $path) {
            $user->update(['name' => $data['name']]);

            $user->profil()->updateOrCreate([], Arr::only($data, [
                'nim', 'no_hp', 'universitas', 'jurusan', 'semester', 'alamat',
            ]));

            return $user->pengajuan()->create([
                'periode_magang_id' => $periode->id,
                'unit_kerja_id' => $data['unit_kerja_id'] ?? null,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'file_surat' => $path['file_surat'],
                'file_cv' => $path['file_cv'],
                'file_proposal' => $path['file_proposal'],
                'deskripsi_projek' => $data['deskripsi_projek'] ?? null,
            ]);
        });

        $this->bersihkanSementara();

        Notifikasi::kirimKeAdmin(
            'Ada pengajuan baru',
            $user->name.' mengajukan magang.',
            route('admin.pengajuan.show', $pengajuan, false),
            true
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

    /** Berkas sementara di session ini: jenis => ['path' => ..., 'nama' => ...]. */
    private function berkasSementara(): array
    {
        return array_filter(
            session(self::SESI, []),
            fn ($item) => isset($item['path']) && Storage::disk('local')->exists($item['path'])
        );
    }

    private function salinKeFinal(string $asal, string $folder): string
    {
        $tujuan = $folder.'/'.basename($asal);

        Storage::disk('local')->copy($asal, $tujuan);

        return $tujuan;
    }

    private function bersihkanSementara(): void
    {
        foreach (session(self::SESI, []) as $item) {
            if (isset($item['path'])) {
                Storage::disk('local')->delete($item['path']);
            }
        }

        session()->forget(self::SESI);
    }
}