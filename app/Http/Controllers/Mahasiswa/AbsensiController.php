<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Notifikasi;
use App\Models\PeriodeMagang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $pengajuan = $this->magang($request);
        $aturan = $pengajuan->periode;
        $hariIni = $pengajuan->absensi()->whereDate('tanggal', today())->first();
        $hariKerja = Absensi::hariKerja(today());
        $bolehPulang = now()->format('H:i') >= substr($aturan->buka_pulang, 0, 5);
        $rekap = $pengajuan->rekapAbsensi();

        return view('mahasiswa.absensi', compact('aturan', 'hariIni', 'hariKerja', 'bolehPulang', 'rekap'));
    }

    public function masuk(Request $request)
    {
        $pengajuan = $this->magang($request);
        $this->cekBelumAbsen($pengajuan);

        $aturan = $pengajuan->periode;
        $terlambat = now()->format('H:i') > substr($aturan->batas_masuk, 0, 5);
        $lokasi = $this->bacaLokasi($request, $aturan, $terlambat);
        $janggal = $this->cekJanggal($lokasi, $aturan);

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
            'alasan_masuk' => $lokasi['alasan'],
            'catatan_sistem' => $janggal,
        ]);

        if ($lokasi['status'] === 'tidak_tersedia' || $janggal) {
            $this->kabariAdmin($pengajuan, 'Presensi perlu dicek', $request->user()->name.': presensi masuk ditandai.');
        }

        return back()->with('sukses', 'Presensi masuk berhasil.');
    }

    public function pulang(Request $request)
    {
        $pengajuan = $this->magang($request);
        $aturan = $pengajuan->periode;
        $absen = $pengajuan->absensi()->whereDate('tanggal', today())->first();

        abort_unless($absen && $absen->jam_masuk && ! $absen->jam_pulang, 403, 'Presensi pulang tidak bisa dilakukan.');
        abort_if(now()->format('H:i') < substr($aturan->buka_pulang, 0, 5), 403, 'Presensi pulang belum dibuka.');

        $lokasi = $this->bacaLokasi($request, $aturan, false);
        $janggal = $this->cekJanggal($lokasi, $aturan);
        $catatan = [$absen->catatan_sistem, $janggal];

        $sama = $lokasi['status'] !== 'luar'
            && $lokasi['latitude'] !== null
            && (float) $absen->latitude_masuk === round($lokasi['latitude'], 7)
            && (float) $absen->longitude_masuk === round($lokasi['longitude'], 7);

        if ($sama) {
            $catatan[] = 'Koordinat masuk dan pulang sama persis';
        }

        $absen->update([
            'status_pulang' => 'normal',
            'jam_pulang' => now()->format('H:i:s'),
            'latitude_pulang' => $lokasi['latitude'],
            'longitude_pulang' => $lokasi['longitude'],
            'jarak_pulang' => $lokasi['jarak'],
            'akurasi_pulang' => $lokasi['akurasi'],
            'ip_pulang' => $request->ip(),
            'lokasi_pulang' => $lokasi['status'],
            'alasan_pulang' => $lokasi['alasan'],
            'catatan_sistem' => implode('. ', array_unique(array_filter($catatan))) ?: null,
        ]);

        if ($lokasi['status'] === 'tidak_tersedia' || $janggal || $sama) {
            $this->kabariAdmin($pengajuan, 'Presensi perlu dicek', $request->user()->name.': presensi pulang ditandai.');
        }

        return back()->with('sukses', 'Presensi pulang berhasil.');
    }

    public function izin(Request $request)
    {
        $pengajuan = $this->magang($request);
        $this->cekBelumAbsen($pengajuan);

        $data = $request->validate([
            'jenis' => 'required|in:sakit,izin',
            'keterangan' => 'required|string|max:255',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $pengajuan->absensi()->create([
            'tanggal' => today(),
            'status' => $data['jenis'],
            'keterangan' => $data['keterangan'],
            'file_bukti' => $request->file('file_bukti')?->store('bukti', 'local'),
        ]);

        $this->kabariAdmin($pengajuan, 'Peserta '.$data['jenis'], $request->user()->name.': '.$data['keterangan']);

        return back()->with('sukses', 'Keterangan berhasil dikirim.');
    }

    public function pulangCepat(Request $request)
    {
        $pengajuan = $this->magang($request);
        $absen = $pengajuan->absensi()->whereDate('tanggal', today())->first();

        abort_unless($absen && $absen->jam_masuk && ! $absen->jam_pulang, 403, 'Izin pulang cepat tidak bisa dilakukan.');

        $data = $request->validate([
            'jenis' => 'required|in:sakit,izin',
            'keterangan' => 'required|string|max:200',
        ]);

        $absen->update([
            'status_pulang' => 'cepat',
            'jam_pulang' => now()->format('H:i:s'),
            'pulang_cepat' => ucfirst($data['jenis']).': '.$data['keterangan'],
        ]);

        $this->kabariAdmin($pengajuan, 'Peserta pulang cepat', $request->user()->name.': '.$data['keterangan']);

        return back()->with('sukses', 'Izin pulang cepat tercatat.');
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

    private function bacaLokasi(Request $request, PeriodeMagang $aturan, bool $terlambat = false)
    {
        $data = $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            'akurasi' => 'nullable|numeric|min:0|max:1000000',
            'alasan' => 'nullable|string|max:100',
        ]);

        $latitude = $data['latitude'] ?? null;
        $longitude = $data['longitude'] ?? null;
        $jarak = null;
        $status = 'tidak_tersedia';

        if ($latitude !== null) {
            $jarak = $this->hitungJarak($latitude, $longitude);

            if ($jarak <= $aturan->radius_meter) {
                $status = 'valid';
            } elseif ($jarak <= $aturan->radius_meter + $aturan->toleransi_meter) {
                $status = 'toleransi';
            } else {
                $status = 'luar';
            }
        }

        $perluAlasan = in_array($status, ['luar', 'tidak_tersedia']) || $terlambat;

        if ($perluAlasan && empty($data['alasan'])) {
            throw ValidationException::withMessages([
                'alasan' => $terlambat
                    ? 'Tulis alasan keterlambatan terlebih dahulu.'
                    : 'Tulis alasan terlebih dahulu.',
            ]);
        }

        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'akurasi' => isset($data['akurasi']) ? (float) $data['akurasi'] : null,
            'jarak' => $jarak,
            'status' => $status,
            'alasan' => $perluAlasan ? $data['alasan'] : null,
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