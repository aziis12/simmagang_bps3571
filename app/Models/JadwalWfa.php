<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalWfa extends Model
{
    protected $table = 'jadwal_wfa';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];
    }

    public static function aktif()
    {
        return static::whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->first();
    }
}