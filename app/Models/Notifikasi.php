<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['dibaca_pada' => 'datetime'];
    }

    public static function kirim($user, $judul, $isi, $link)
    {
        $notifikasi = static::create([
            'user_id' => $user->id,
            'judul' => $judul,
            'isi' => Str::limit((string) $isi, 250),
            'link' => $link,
        ]);

        PushLangganan::kirimKe($user, $notifikasi);

        return $notifikasi;
    }

    public static function kirimKeAdmin($judul, $isi, $link)
    {
        foreach (User::where('role', 'admin')->get() as $admin) {
            static::kirim($admin, $judul, $isi, $link);
        }
    }

    public static function hitungBadge($user)
    {
        $badge = ['notif' => $user->notifikasi()->whereNull('dibaca_pada')->count()];

        if ($user->role === 'admin') {
            $badge['pengajuan'] = Pengajuan::whereIn('status', ['diajukan', 'diproses'])->count();
            $badge['logbook'] = Logbook::where('status', 'menunggu')->count();
            $badge['tinjauan'] = Absensi::ditandai()->whereNull('tinjauan')->count();
        } else {
            $badge['logbook'] = $user->magangDimulai()?->logbook()->where('status', 'perbaikan')->count() ?? 0;
        }

        $terbaru = $user->notifikasi()->whereNull('dibaca_pada')->latest('id')->first();

        $badge['terbaru'] = $terbaru ? [
            'id' => $terbaru->id,
            'judul' => $terbaru->judul,
            'isi' => $terbaru->isi,
            'link' => route('notifikasi.buka', $terbaru, false),
        ] : null;

        return $badge;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}