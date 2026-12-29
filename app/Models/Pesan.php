<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['dibaca_pada' => 'datetime'];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    /** Tulisan pemberitahuan di atas halaman. Null kalau tidak ada pesan yang belum dibaca. */
    public static function ringkasanBaru(User $user): ?array
    {
        $query = static::whereNull('dibaca_pada');

        if ($user->role === 'mahasiswa') {
            $jumlah = $query->where('mahasiswa_id', $user->id)->where('pengirim_id', '!=', $user->id)->count();

            return $jumlah ? [
                'teks' => 'Ada '.$jumlah.' pesan baru dari admin',
                'link' => route('mahasiswa.pengajuan.index', [], false).'#chat',
            ] : null;
        }

        if ($user->role !== 'admin') {
            return null;
        }

        // Untuk admin: pesan yang dikirim mahasiswa.
        $belum = $query->whereColumn('pengirim_id', 'mahasiswa_id')->orderByDesc('id')->get();

        if ($belum->isEmpty()) {
            return null;
        }

        $mahasiswa = $belum->first()->mahasiswa;
        $pengajuan = $mahasiswa->pengajuan()->latest('id')->first();
        $orang = $belum->pluck('mahasiswa_id')->unique()->count();

        return [
            'teks' => 'Ada '.$belum->count().' pesan baru dari '.$mahasiswa->name
                .($orang > 1 ? ' dan '.($orang - 1).' mahasiswa lain' : ''),
            'link' => $pengajuan
                ? route('admin.pengajuan.show', $pengajuan, false).'#chat'
                : route('admin.pengajuan.index', [], false),
        ];
    }
}