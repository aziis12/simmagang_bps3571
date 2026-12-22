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
            && ! in_array($tanggalString, config('magang.libur'))
            && ! HariLibur::whereDate('tanggal', $tanggalString)->exists();
    }

    public function scopeDitandai($query)
    {
        return $query->whereNotNull('jam_masuk')
            ->where(function ($query) {
                $query->whereNotNull('jam_pulang')
                    ->orWhereDate('tanggal', '<', today());
            })
            ->where(function ($query) {
                $query->where('lokasi_masuk', 'tidak_tersedia')
                    ->orWhere('lokasi_pulang', 'tidak_tersedia')
                    ->orWhereNotNull('catatan_sistem');
            });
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

    public function daftarTanda()
    {
        if (! $this->jam_masuk) {
            return [];
        }

        $tanda = [];

        foreach (['masuk', 'pulang'] as $waktu) {
            if ($this->{"lokasi_$waktu"} === 'tidak_tersedia') {
                $tanda[] = ucfirst($waktu).' tanpa lokasi';
            }
        }

        if ($this->catatan_sistem) {
            $tanda = array_merge($tanda, explode('. ', $this->catatan_sistem));
        }

        return $tanda;
    }

    public function perluTinjauan()
    {
        return $this->tinjauan === null
            && $this->daftarTanda() !== []
            && ($this->jam_pulang || $this->tanggal->lt(today()));
    }

    public function terima()
    {
        $this->batalkan();
        $this->update(['tinjauan' => 'diterima']);
    }

    public function tolak()
    {
        if ($this->tinjauan === 'ditolak') {
            return;
        }

        $this->update([
            'tinjauan' => 'ditolak',
            'status_awal' => $this->status,
            'status' => 'alpa',
        ]);
    }

    public function batalkan()
    {
        $this->update([
            'tinjauan' => null,
            'status' => $this->status_awal ?? $this->status,
            'status_awal' => null,
        ]);
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}