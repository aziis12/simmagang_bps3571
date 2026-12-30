<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function logbook()
    {
        return $this->hasMany(Logbook::class);
    }

    public function bimbingan()
    {
        return $this->hasMany(Pengajuan::class, 'pembimbing_id');
    }
}
