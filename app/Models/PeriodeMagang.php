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

    public function jumlahTerisi(): int
    {
        return $this->pengajuan()
            ->whereIn('status', ['booking', 'cek_berkas', 'diterima'])
            ->whereDate('tanggal_selesai', '>=', today())
            ->count();
    }

    public function sisaKuota(): ?int
    {
        if ($this->kuota === null) {
            return null;
        }

        return max($this->kuota - $this->jumlahTerisi(), 0);
    }

    public function penuh(): bool
    {
        return $this->kuota !== null && $this->sisaKuota() <= 0;
    }
}