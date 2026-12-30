<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $guarded = ['id'];

    public const UNTUK = ['bps' => 'BPS Kota Kediri', 'pembimbing' => 'Pembimbing'];

    public const JENIS = ['nilai' => 'Nilai 1 sampai 5', 'isian' => 'Jawaban tulisan'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class);
    }
}