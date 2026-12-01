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
        return $tanggal->isWeekday() && ! in_array($tanggal->toDateString(), config('magang.libur'));
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}