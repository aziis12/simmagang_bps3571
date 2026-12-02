<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function profil()
    {
        return $this->hasOne(ProfilMahasiswa::class);
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function magangAktif()
    {
        return $this->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->first();
    }

    public function magangDimulai()
    {
        return $this->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tanggal_mulai', '<=', today())
            ->latest('tanggal_mulai')
            ->first();
    }

        public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }
    
    public function bisaMengajukan()
    {
        foreach ($this->pengajuan as $item) {
            if ($item->masihBerjalan()) {
                return false;
            }
        }

        return true;
    }
}