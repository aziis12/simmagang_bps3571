<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $guarded = ['id'];

    public const JENIS = ['radio' => 'Radio button', 'dropdown' => 'Dropdown'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'opsi' => 'array'];
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class);
    }
}