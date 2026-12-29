<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\PeriodeMagang;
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
        $sementara = collect($this->berkasSementara())->map(fn ($item) => $item['nama'])->all();

        return view('mahasiswa.pengajuan.form', compact('user', 'profil', 'sementara'));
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

        // CV sudah diunggah lewat JS, jadi cek keberadaannya di sini.
        $request->merge([
            'file_cv' => $sementara['cv']['nama'] ?? null,
        ]);

        $data = $request->validate([
            // Wajib kalau belum punya foto profil.
            'foto' => [
                'bail', $user->foto ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048',
                function ($atribut, $nilai, $gagal) {
                    $ukuran = @getimagesize($nilai->getRealPath());

                    if (! $ukuran || ! $ukuran[0] || ! $ukuran[1]) {
                        return $gagal('Foto tidak bisa dibaca.');
                    }

                    $rasio = $ukuran[0] / $ukuran[1];

                    if ($rasio < 0.6 || $rasio > 0.8) {
                        return $gagal('Foto harus tegak dengan rasio 3x4 atau 4x6.');
                    }

                    if ($ukuran[0] < 200) {
                        return $gagal('Foto terlalu kecil, minimal lebar 200 px.');
                    }
                },
            ],
            'name' => 'required|string|max:100',
            'nim' => ['required', 'string', 'max:30', Rule::unique('profil_mahasiswa')->ignore($user->id, 'user_id')],
            'no_hp' => 'required|string|max:20',
            'universitas' => 'required|string|max:150',
            'jurusan' => 'required|string|max:100',
            'semester' => 'nullable|integer|between:1,14',
            'alamat' => 'nullable|string|max:255',
            // Tanggal boleh yang sudah lewat, untuk yang sudah terlanjur magang.
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'jenis_magang' => ['required', Rule::in(array_keys(Pengajuan::JENIS))],
            'file_cv' => 'required',
        ], [
            'foto.required' => 'Foto belum dipilih.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Foto maksimal 2 MB.',
            'file_cv.required' => 'CV belum diunggah.',
            'jenis_magang.required' => 'Jenis magang belum dipilih.',
        ]);

        $cv = $this->salinKeFinal($sementara['cv']['path'], 'cv');
        $fotoLama = $user->foto;
        $foto = $request->file('foto')?->store('foto', 'public');

        $pengajuan = DB::transaction(function () use ($user, $data, $periode, $cv, $foto) {
            $user->update(['name' => $data['name'], 'foto' => $foto ?? $user->foto]);

            $user->profil()->updateOrCreate([], Arr::only($data, [
                'nim', 'no_hp', 'universitas', 'jurusan', 'semester', 'alamat',
            ]));

            return $user->pengajuan()->create([
                'periode_magang_id' => $periode->id,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'jenis_magang' => $data['jenis_magang'],
                'file_cv' => $cv,
            ]);
        });

        if ($foto && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        $this->bersihkanSementara();

        Notifikasi::kirimKeAdmin(
            'Ada pengajuan baru',
            $user->name.' mengajukan magang.',
            route('admin.pengajuan.show', $pengajuan, false),
            true
        );

        return redirect()->route('mahasiswa.pengajuan.index')->with('sukses', 'Pengajuan berhasil dikirim.');
    }

    /** Tahap 2: unggah surat pengantar (wajib), proposal dan mini projek (boleh kosong). */
    public function lengkapi(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id === $request->user()->id, 403);

        if ($pengajuan->status !== 'booking') {
            return redirect()->route('mahasiswa.pengajuan.index');
        }

        $request->validate([
            'file_surat' => [$pengajuan->file_surat ? 'nullable' : 'required', 'file', 'mimes:pdf', 'max:2048'],
            'file_proposal' => 'nullable|file|mimes:pdf|max:2048',
            'deskripsi_projek' => 'nullable|string|max:2000',
        ], [
            'file_surat.required' => 'Surat pengantar belum dipilih.',
        ], ['file_surat' => 'surat pengantar', 'file_proposal' => 'proposal', 'deskripsi_projek' => 'rencana mini projek']);

        $data = [
            'status' => 'cek_berkas',
            'catatan_admin' => null,
            'deskripsi_projek' => $request->deskripsi_projek,
        ];

        foreach (['surat' => 'file_surat', 'proposal' => 'file_proposal'] as $folder => $kolom) {
            if ($request->hasFile($kolom)) {
                $data[$kolom] = $request->file($kolom)->store($folder, 'local');
            }
        }

        $pengajuan->update($data);

        Notifikasi::kirimKeAdmin(
            'Berkas sudah diunggah',
            $request->user()->name.' mengunggah berkas. Silakan diperiksa.',
            route('admin.pengajuan.show', $pengajuan, false),
            true
        );

        return redirect()->route('mahasiswa.pengajuan.index')->with('sukses', 'Berkas berhasil dikirim.');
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