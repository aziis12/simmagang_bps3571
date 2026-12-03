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

    public function labelStatus()
    {
        if ($this->status === 'diterima' && $this->tanggal_selesai->lt(today())) {
            return 'selesai';
        }

        return $this->status;
    }

    public function masihBerjalan()
    {
        return ! in_array($this->labelStatus(), ['ditolak', 'selesai']);
    }

    public function rekapAbsensi()
    {
        $catatan = $this->absensi->keyBy(fn ($absen) => $absen->tanggal->toDateString());
        $akhir = $this->tanggal_selesai->min(today());
        $rekap = [];

        for ($tanggal = $this->tanggal_mulai->copy(); $tanggal->lte($akhir); $tanggal->addDay()) {
            if (! Absensi::hariKerja($tanggal)) {
                continue;
            }

            $absen = $catatan->get($tanggal->toDateString());

            $rekap[] = [
                'tanggal' => $tanggal->copy(),
                'status' => $absen?->status ?? ($tanggal->lt(today()) ? 'alpa' : 'belum'),
                'absen' => $absen,
            ];
        }

        return array_reverse($rekap);
    }

    public function rekapBulan($bulan)
    {
        $awal = $bulan->copy()->startOfMonth()->max($this->tanggal_mulai);
        $akhir = $bulan->copy()->endOfMonth()->min($this->tanggal_selesai)->min(today());
        $catatan = $this->absensi->keyBy(fn ($absen) => $absen->tanggal->toDateString());
        $rekap = [];

        for ($tanggal = $awal->copy(); $tanggal->lte($akhir); $tanggal->addDay()) {
            if (! Absensi::hariKerja($tanggal)) {
                continue;
            }

            $absen = $catatan->get($tanggal->toDateString());

            $rekap[] = [
                'tanggal' => $tanggal->copy(),
                'status' => $absen?->status ?? ($tanggal->lt(today()) ? 'alpa' : 'belum'),
                'absen' => $absen,
            ];
        }

        return $rekap;
    }

    public function logbookBulan($bulan)
    {
        return $this->logbook
            ->filter(fn ($item) => $item->tanggal->isSameMonth($bulan))
            ->sortBy('tanggal')
            ->values();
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