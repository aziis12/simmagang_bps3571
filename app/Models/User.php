<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'foto'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function profil()
    {
        return $this->hasOne(ProfilMahasiswa::class);
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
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

    /**
     * Alasan mahasiswa tidak boleh mengajukan lagi.
     * Null berarti boleh mengajukan (belum pernah mengajukan, atau semua pengajuan sebelumnya ditolak).
     */
    public function alasanTidakBisaMengajukan()
    {
        $status = $this->pengajuan()
            ->whereIn('status', ['diajukan', 'diproses', 'booking', 'cek_berkas', 'diterima'])
            ->pluck('status');

        if ($status->contains('diterima')) {
            return 'Kamu sudah diterima magang, jadi tidak bisa mengajukan lagi.';
        }

        if ($status->contains('booking')) {
            return 'Kamu lolos seleksi. Lengkapi berkas di bawah sebelum batas waktunya.';
        }

        if ($status->isNotEmpty()) {
            return 'Pengajuanmu masih diproses admin, jadi belum bisa mengajukan lagi.';
        }

        return null;
    }

    public function bisaMengajukan()
    {
        return $this->alasanTidakBisaMengajukan() === null;
    }
}