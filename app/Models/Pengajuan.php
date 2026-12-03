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
        ];
    }

    public static function pesertaBulan($bulan)
    {
        return static::with(['user.profil', 'absensi', 'logbook'])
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
            ->sortBy('tanggal')
            ->values();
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeMagang::class, 'periode_magang_id');
    }

    public function unit()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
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