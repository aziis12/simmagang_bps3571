<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    public const LAINNYA = 'lainnya';

    protected $table = 'logbook';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    /** "08:00 - 10:00", atau "-" untuk logbook lama yang belum punya jam. */
    public function rentangJam(): string
    {
        if (! $this->jam_mulai || ! $this->jam_selesai) {
            return '-';
        }

        return substr($this->jam_mulai, 0, 5).' - '.substr($this->jam_selesai, 0, 5);
    }

    /** Lama mengerjakan dalam menit. */
    public function durasiMenit(): int
    {
        if (! $this->jam_mulai || ! $this->jam_selesai) {
            return 0;
        }

        [$jamA, $menitA] = explode(':', $this->jam_mulai);
        [$jamB, $menitB] = explode(':', $this->jam_selesai);

        return max(((int) $jamB * 60 + (int) $menitB) - ((int) $jamA * 60 + (int) $menitA), 0);
    }

    /** 450 menit menjadi "7,5". */
    public static function teksJam(int $menit): string
    {
        return rtrim(rtrim(number_format($menit / 60, 1, ',', ''), '0'), ',');
    }
}