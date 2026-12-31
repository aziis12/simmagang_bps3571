<?php

namespace App\Models;

use App\Mail\NotifikasiEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['dibaca_pada' => 'datetime'];
    }

    public static function kirim($user, $judul, $isi, $link, bool $email = false)
    {
        $notifikasi = static::create([
            'user_id' => $user->id,
            'judul' => $judul,
            'isi' => Str::limit((string) $isi, 250),
            'link' => $link,
        ]);

        if ($email) {
            static::kirimEmail($user, $notifikasi);
        }

        return $notifikasi;
    }

    public static function kirimKeAdmin($judul, $isi, $link, bool $email = false)
    {
        foreach (User::where('role', 'admin')->get() as $admin) {
            static::kirim($admin, $judul, $isi, $link, $email);
        }
    }

    private static function kirimEmail($user, $notifikasi)
    {
        if (! $user->email) {
            return;
        }

        $pengirim = auth()->user();

        // Email ke admin datang dari mahasiswa, email ke mahasiswa datang dari admin.
        $peranPengirim = $user->role === 'admin' ? 'mahasiswa' : 'admin';

        if ($pengirim?->role !== $peranPengirim) {
            $pengirim = null;
        }

        try {
            Mail::to($user->email)->send(new NotifikasiEmail($notifikasi, $pengirim));
        } catch (Throwable $e) {
            report($e);
        }
    }

    public static function hitungBadge($user)
    {
        $badge = ['notif' => $user->notifikasi()->whereNull('dibaca_pada')->count()];

        if ($user->role === 'admin') {
            $badge['pengajuan'] = Pengajuan::whereIn('status', ['diajukan', 'diproses', 'cek_berkas'])->count();
            $badge['sertifikat'] = Sertifikat::perluDibuat()->count();
        }

        $terbaru = $user->notifikasi()->whereNull('dibaca_pada')->latest('id')->first();

        $badge['terbaru'] = $terbaru ? [
            'id' => $terbaru->id,
            'judul' => $terbaru->judul,
            'isi' => $terbaru->isi,
            'link' => route('notifikasi.buka', $terbaru),
        ] : null;

        return $badge;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}