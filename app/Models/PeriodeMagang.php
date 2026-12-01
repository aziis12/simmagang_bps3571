<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeMagang extends Model
{
    protected $table = 'periode_magang';

    protected $guarded = ['id'];

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }
}