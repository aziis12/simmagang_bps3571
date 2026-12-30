<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'batas_berkas' => 'date',
            'pembimbing_id' => 'integer',
        ];
    }

    public const HARI_BERKAS = 14;

    public const JENIS = [
        'mandiri' => 'Magang mandiri',
        'kampus' => 'Magang kampus/sekolah',
    ];

    public function labelJenis(): string
    {
        return self::JENIS[$this->jenis_magang] ?? '-';
    }

    /** Booking yang lewat batas unggah berkas jadi hangus, kuotanya kembali. */
    public static function hanguskanLewatBatas(): void
    {
        $lewat = static::with('user')
            ->where('status', 'booking')
            ->whereDate('batas_berkas', '<', today())
            ->get();

        foreach ($lewat as $item) {
            $item->update(['status' => 'hangus']);

            Notifikasi::kirim(
                $item->user,
                'Booking magang hangus',
                'Batas unggah berkas sudah lewat. Hubungi admin lewat chat kalau butuh perpanjangan.',
                route('mahasiswa.pengajuan.index', [], false),
                true
            );
        }
    }

    /** Tanggal paling awal yang boleh dipilih admin saat memperpanjang batas. */
    public function batasPalingAwal()
    {
        return $this->batas_berkas?->gte(today()) ? $this->batas_berkas->copy()->addDay() : today();
    }

    public static function pesertaBulan($bulan)
    {
        return static::with(['user.profil', 'absensi', 'logbook.pegawai', 'penilaian'])
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', $bulan->copy()->endOfMonth()->toDateString())
            ->whereDate('tanggal_mulai', '<=', today()->toDateString())
            ->whereDate('tanggal_selesai', '>=', $bulan->toDateString())
            ->get()
            ->sortBy(fn ($item) => $item->user->name)
            ->values();
    }

    public function selesai(): bool
    {
        return $this->status === 'diterima' && $this->tanggal_selesai->lt(today());
    }

    public function labelStatus()
    {
        return $this->selesai() ? 'selesai' : $this->status;
    }

    public function rekapAbsensi()
    {
        $akhir = $this->tanggal_selesai->copy()->min(today());

        return array_reverse($this->susunRekap($this->tanggal_mulai, $akhir));
    }

    public function rekapBulan($bulan)
    {
        $awal = $bulan->copy()->startOfMonth()->max($this->tanggal_mulai);
        $akhir = $bulan->copy()->endOfMonth()->min($this->tanggal_selesai)->min(today());

        return $this->susunRekap($awal, $akhir);
    }

    public function logbookBulan($bulan)
    {
        return $this->logbook
            ->filter(fn ($item) => $item->tanggal->isSameMonth($bulan))
            ->sortBy([['tanggal', 'asc'], ['jam_mulai', 'asc'], ['id', 'asc']])
            ->values();
    }

    /**
     * Keaktifan logbook satu bulan, dihitung dari JAM kerja (bukan jumlah tugas).
     * Persen = jam yang diisi / (hari wajib x target jam per hari).
     * Jam di atas target pada satu hari tidak menutupi hari lain.
     * Hari wajib = hari kerja magang di luar sakit/izin. Hari ini dihitung kalau sudah diisi.
     */
    public function ringkasanLogbook($bulan): array
    {
        $isi = $this->logbookBulan($bulan)->groupBy(fn ($item) => $item->tanggal->toDateString());
        $rekap = collect($this->rekapBulan($bulan))
            ->keyBy(fn ($baris) => $baris['tanggal']->toDateString());

        $wajib = $rekap->filter(fn ($baris, $tanggal) => ! in_array($baris['status'], ['sakit', 'izin'])
            && ($baris['tanggal']->lt(today()) || $isi->has($tanggal)));

        $target = (int) round(config('magang.jam_per_hari') * 60);
        $menit = $isi->map(fn ($daftar) => $daftar->sum(fn ($item) => $item->durasiMenit()));
        $diakui = $wajib->keys()->sum(fn ($tanggal) => min($menit->get($tanggal, 0), $target));

        $terisi = $wajib->keys()->filter(fn ($tanggal) => $isi->has($tanggal))->count();
        $persen = $wajib->count() && $target > 0
            ? (int) round($diakui / ($wajib->count() * $target) * 100)
            : null;

        return [
            'isi' => $isi,
            'rekap' => $rekap,
            'menit' => $menit,
            'jam' => Logbook::teksJam((int) $menit->sum()),
            'target' => $target,
            'wajib' => $wajib->count(),
            'terisi' => $terisi,
            'kegiatan' => $isi->flatten(1)->count(),
            'persen' => $persen,
        ] + self::tingkatRate($persen);
    }

    public static function tingkatRate(?int $persen): array
    {
        return match (true) {
            $persen === null => ['label' => 'Belum dinilai', 'warna' => '#e5e7eb', 'teks' => '#374151'],
            $persen >= 80 => ['label' => 'Rajin', 'warna' => '#bbf7d0', 'teks' => '#14532d'],
            $persen >= 50 => ['label' => 'Cukup', 'warna' => '#fef08a', 'teks' => '#713f12'],
            default => ['label' => 'Kurang', 'warna' => '#fecaca', 'teks' => '#7f1d1d'],
        };
    }

    /**
     * Setiap baris: tanggal, status (hari), masuk (tepat/terlambat), pulang (normal/cepat/tidak_absen), absen.
     */
    private function susunRekap($awal, $akhir)
    {
        $catatan = $this->absensi->keyBy(fn ($absen) => $absen->tanggal->toDateString());
        $rekap = [];

        for ($tanggal = $awal->copy(); $tanggal->lte($akhir); $tanggal->addDay()) {
            if (! Absensi::hariKerja($tanggal)) {
                continue;
            }

            $absen = $catatan->get($tanggal->toDateString());

            // Yang daftar menyusul (sudah terlanjur magang) tidak dihitung alpa sebelum punya akun pengajuan.
            if (! $absen && $this->created_at && $tanggal->lt($this->created_at->copy()->startOfDay())) {
                continue;
            }
            $hadir = $absen?->status === 'hadir';

            $rekap[] = [
                'tanggal' => $tanggal->copy(),
                'status' => $absen?->status ?? ($tanggal->lt(today()) ? 'alpa' : 'belum'),
                'masuk' => $hadir ? $absen->status_masuk : null,
                'pulang' => $hadir ? $absen->statusPulang() : null,
                'absen' => $absen,
            ];
        }

        return $rekap;
    }

    /** Bulan magang yang sudah berjalan, format 2027-01. */
    public function daftarBulan(): array
    {
        $akhir = $this->tanggal_selesai->copy()->min(today())->startOfMonth();
        $daftar = [];

        for ($b = $this->tanggal_mulai->copy()->startOfMonth(); $b->lte($akhir); $b->addMonth()) {
            $daftar[] = $b->format('Y-m');
        }

        return $daftar;
    }

    /** Bisa dinilai setelah bulannya selesai, atau setelah magangnya selesai. */
    public function bisaDinilai($bulan): bool
    {
        return in_array($bulan->format('Y-m'), $this->daftarBulan())
            && $bulan->copy()->endOfMonth()->min($this->tanggal_selesai)->lt(today());
    }

    public function pembimbing()
    {
        return $this->belongsTo(Pegawai::class, 'pembimbing_id');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeMagang::class, 'periode_magang_id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function logbook()
    {
        return $this->hasMany(Logbook::class);
    }
}