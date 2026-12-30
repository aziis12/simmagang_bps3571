<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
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
}