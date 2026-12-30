<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KebutuhanMagang extends Model
{
    protected $table = 'kebutuhan_magang';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['butuh' => 'boolean'];
    }

    /** Bulan yang belum diatur admin dianggap masih butuh. */
    public static function masihButuh($tanggal): bool
    {
        return static::where('bulan', $tanggal->format('Y-m'))->value('butuh') ?? true;
    }

    /** Nama bulan bertanda "cukup" di antara dua tanggal. */
    public static function bulanCukup($mulai, $selesai): array
    {
        return static::where('butuh', false)
            ->whereBetween('bulan', [$mulai->format('Y-m'), $selesai->format('Y-m')])
            ->orderBy('bulan')
            ->pluck('bulan')
            ->map(fn ($b) => \Carbon\Carbon::createFromFormat('!Y-m', $b)->locale('id')->translatedFormat('F Y'))
            ->all();
    }
}