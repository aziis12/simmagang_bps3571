<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    protected $table = 'sertifikat';

    protected $guarded = ['id'];

    public const HARI = 5;

    protected function casts(): array
    {
        return ['diingatkan_pada' => 'datetime', 'kuesioner_pada' => 'datetime'];
    }

    public static function waktunya(Pengajuan $pengajuan, ?self $sertifikat = null): bool
    {
        if ($sertifikat?->file) {
            return true;
        }

        return today()->gte($pengajuan->tanggal_selesai->copy()->subDays(self::HARI));
    }

    public static function perluDibuat()
    {
        return Pengajuan::where('status', 'diterima')
            ->whereDate('tanggal_selesai', '>=', today()->subDays(30))
            ->whereDate('tanggal_selesai', '<=', today()->addDays(self::HARI))
            ->whereNotIn('id', self::whereNotNull('file')->pluck('pengajuan_id'));
    }

    public static function ingatkanAdmin(): void
    {
        foreach (self::perluDibuat()->with('user')->get() as $pengajuan) {
            $sertifikat = self::firstOrCreate(['pengajuan_id' => $pengajuan->id]);

            if ($sertifikat->diingatkan_pada) {
                continue;
            }

            $sertifikat->update(['diingatkan_pada' => now()]);

            Notifikasi::kirimKeAdmin(
                'Siapkan sertifikat',
                $pengajuan->user->name.' selesai magang '.$pengajuan->tanggal_selesai->translatedFormat('d F Y').'.',
                route('admin.sertifikat', [], false)
            );
        }
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}