<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public static function hariKerja($tanggal)
    {
        $tanggalString = $tanggal->toDateString();

        return $tanggal->isWeekday()
            && ! isset(\App\Support\LiburNasional::semua()[$tanggalString])
            && ! HariLibur::whereDate('tanggal', $tanggalString)->exists();
    }

    /**
     * normal / cepat bila sudah pulang, tidak_absen bila hari sudah lewat tanpa absen pulang,
     * null bila belum waktunya atau tidak masuk.
     */
    public function statusPulang()
    {
        if (! $this->jam_masuk) {
            return null;
        }

        if ($this->jam_pulang) {
            return $this->status_pulang ?? 'normal';
        }

        return $this->tanggal->lt(today()) ? 'tidak_absen' : null;
    }

    public function labelKerja($waktu)
    {
        return match ($this->{"lokasi_$waktu"}) {
            'valid', 'toleransi' => 'wfo',
            'luar' => 'wfa',
            'tidak_tersedia' => 'tanpa_lokasi',
            default => null,
        };
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}