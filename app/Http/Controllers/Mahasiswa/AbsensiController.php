<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JadwalWfa;
use App\Models\Notifikasi;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'status' => 'nullable|in:hadir,terlambat,cepat,sakit,izin,alpa',
        ]);

        $pengajuan = $this->magang($request);
        $aturan = $pengajuan->periode;
        $hariIni = $pengajuan->absensi()->whereDate('tanggal', today())->first();
        $hariKerja = Absensi::hariKerja(today());
        $bolehPulang = now()->format('H:i') >= substr($aturan->buka_pulang, 0, 5);
        $rekap = collect($pengajuan->rekapAbsensi())
            ->when($data['dari'] ?? null, fn ($daftar, $tanggal) => $daftar->filter(
                fn ($baris) => $baris['tanggal']->toDateString() >= $tanggal
            ))
            ->when($data['sampai'] ?? null, fn ($daftar, $tanggal) => $daftar->filter(
                fn ($baris) => $baris['tanggal']->toDateString() <= $tanggal
            ))
            ->values()
            ->all();
        $dari = $data['dari'] ?? '';
        $sampai = $data['sampai'] ?? '';
        $status = $data['status'] ?? '';
        $wfa = JadwalWfa::aktif();

        return view('mahasiswa.absensi', compact(
            'aturan', 'hariIni', 'hariKerja', 'bolehPulang', 'rekap', 'dari', 'sampai', 'status', 'wfa'
        ));
    }

    public function masuk(Request $request)
    {
        $pengajuan = $this->magang($request);
        $this->cekBelumAbsen($pengajuan);

        $aturan = $pengajuan->periode;
        $lokasi = $this->bacaLokasi($request, $aturan);
        $janggal = $this->cekJanggal($lokasi, $aturan);
        $terlambat = now()->format('H:i') > substr($aturan->batas_masuk, 0, 5);

        $pengajuan->absensi()->create([
            'tanggal' => today(),
            'status' => 'hadir',
            'status_masuk' => $terlambat ? 'terlambat' : 'tepat',
            'jam_masuk' => now()->format('H:i:s'),
            'latitude_masuk' => $lokasi['latitude'],
            'longitude_masuk' => $lokasi['longitude'],
            'jarak_masuk' => $lokasi['jarak'],
            'akurasi_masuk' => $lokasi['akurasi'],
            'ip_masuk' => $request->ip(),
            'lokasi_masuk' => $lokasi['status'],
            'catatan_sistem' => $janggal,
        ]);

        if ($janggal) {
            $this->kabariAdmin($pengajuan, 'Presensi perlu dicek', $request->user()->name.': presensi masuk ditandai.');
        }

        return back()->with('sukses', 'Presensi masuk berhasil.');
    }

    public function pulang(Request $request)
    {
        $pengajuan = $this->magang($request);
        $aturan = $pengajuan->periode;
        $absen = $this->absenBelumPulang($pengajuan);

        abort_if(now()->format('H:i') < substr($aturan->buka_pulang, 0, 5), 403, 'Presensi pulang belum dibuka.');

        $this->catatPulang($request, $pengajuan, $absen, ['status_pulang' => 'normal']);

        return back()->with('sukses', 'Presensi pulang berhasil.');
    }

        public function pulangCepat(Request $request)
    {
        $pengajuan = $this->magang($request);
        $absen = $this->absenBelumPulang($pengajuan);

        $data = $request->validate(['keterangan' => 'required|string|max:200']);

        $this->catatPulang($request, $pengajuan, $absen, [
            'status_pulang' => 'cepat',
            'pulang_cepat' => $data['keterangan'],
        ]);

        $this->kabariAdmin($pengajuan, 'Peserta pulang cepat', $request->user()->name.': '.$data['keterangan']);

        return back()->with('sukses', 'Pulang lebih cepat tercatat.');
    }

    public function izin(Request $request)
    {
        $pengajuan = $this->magang($request);
        $this->cekBelumAbsen($pengajuan);

        $data = $request->validate([
            'jenis' => 'required|in:sakit,izin',
            'keterangan' => 'required|string|max:255',
        ]);

        $pengajuan->absensi()->create([
            'tanggal' => today(),
            'status' => $data['jenis'],
            'keterangan' => $data['keterangan'],
        ]);

        $this->kabariAdmin($pengajuan, 'Peserta '.$data['jenis'], $request->user()->name.': '.$data['keterangan']);

        return back()->with('sukses', 'Keterangan berhasil dikirim.');
    }

    private function catatPulang(Request $request, $pengajuan, $absen, array $tambahan)
    {
        $aturan = $pengajuan->periode;
        $lokasi = $this->bacaLokasi($request, $aturan);
        $janggal = $this->cekJanggal($lokasi, $aturan);
        $catatan = implode('. ', array_unique(array_filter([$absen->catatan_sistem, $janggal])));

        $absen->update($tambahan + [
            'jam_pulang' => now()->format('H:i:s'),
            'latitude_pulang' => $lokasi['latitude'],
            'longitude_pulang' => $lokasi['longitude'],
            'jarak_pulang' => $lokasi['jarak'],
            'akurasi_pulang' => $lokasi['akurasi'],
            'ip_pulang' => $request->ip(),
            'lokasi_pulang' => $lokasi['status'],
            'catatan_sistem' => $catatan ?: null,
        ]);

        if ($janggal) {
            $this->kabariAdmin($pengajuan, 'Presensi perlu dicek', $request->user()->name.': presensi pulang ditandai.');
        }
    }

    private function absenBelumPulang($pengajuan)
    {
        $absen = $pengajuan->absensi()->whereDate('tanggal', today())->first();

        abort_unless($absen && $absen->jam_masuk && ! $absen->jam_pulang, 403, 'Presensi pulang tidak bisa dilakukan.');

        return $absen;
    }

    private function kabariAdmin($pengajuan, string $judul, string $isi)
    {
        Notifikasi::kirimKeAdmin($judul, $isi, route('admin.absensi.peserta', $pengajuan, false));
    }

    private function magang(Request $request)
    {
        $pengajuan = $request->user()->magangAktif();

        abort_unless($pengajuan, 403, 'Menu presensi aktif saat kamu sedang magang.');

        return $pengajuan;
    }

    private function cekBelumAbsen($pengajuan)
    {
        abort_unless(Absensi::hariKerja(today()), 403, 'Hari ini libur.');
        abort_if($pengajuan->absensi()->whereDate('tanggal', today())->exists(), 403, 'Kamu sudah mengisi presensi hari ini.');
    }

    private function bacaLokasi(Request $request, PeriodeMagang $aturan)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'akurasi' => 'nullable|numeric|min:0|max:1000000',
        ], [
            'latitude.required' => 'Lokasi belum terbaca. Aktifkan GPS dan izin lokasi.',
        ]);

        $jarak = $this->hitungJarak($data['latitude'], $data['longitude']);

        $status = match (true) {
            $jarak <= $aturan->radius_meter => 'valid',
            $jarak <= $aturan->radius_meter + $aturan->toleransi_meter => 'toleransi',
            default => 'luar',
        };

        if ($status === 'luar' && ! JadwalWfa::aktif()) {
            throw ValidationException::withMessages([
                'latitude' => 'Kamu '.$jarak.' meter dari kantor. Presensi di luar kantor hanya bisa saat jadwal WFA.',
            ]);
        }

        return [
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'akurasi' => isset($data['akurasi']) ? (float) $data['akurasi'] : null,
            'jarak' => $jarak,
            'status' => $status,
        ];
    }

    private function hitungJarak($latitude, $longitude)
    {
        $lat1 = deg2rad(config('magang.latitude'));
        $lat2 = deg2rad($latitude);
        $selisihLat = $lat2 - $lat1;
        $selisihLng = deg2rad($longitude - config('magang.longitude'));

        $a = sin($selisihLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($selisihLng / 2) ** 2;

        return (int) round(6371000 * 2 * asin(sqrt($a)));
    }

    private function cekJanggal(array $lokasi, PeriodeMagang $aturan)
    {
        if ($lokasi['akurasi'] === null) {
            return null;
        }

        if ($lokasi['akurasi'] < 1) {
            return 'Akurasi tidak wajar';
        }

        if ($lokasi['status'] !== 'luar' && $lokasi['akurasi'] > $aturan->radius_meter + $aturan->toleransi_meter) {
            return 'Akurasi lokasi rendah';
        }

        return null;
    }
}