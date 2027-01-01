<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $guarded = ['id'];

    public const JENIS = ['skala' => 'Skala 1-5', 'uraian' => 'Isian uraian', 'ya_tidak' => 'Ya / Tidak'];

    public const SKALA = [1 => 'Sangat kurang', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat baik'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class);
    }
}