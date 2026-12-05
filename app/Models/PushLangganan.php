<?php

namespace App\Models;

use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class PushLangganan extends Model
{
    protected $table = 'push_langganan';

    protected $guarded = ['id'];

    public static $hasil = '';

    public static function kirimKe($user, $notifikasi)
    {
        if (! config('push.public') || ! config('push.private')) {
            static::$hasil = 'Kunci VAPID belum terbaca di .env';
            return;
        }

        $daftar = static::where('user_id', $user->id)->get();

        if ($daftar->isEmpty()) {
            static::$hasil = 'Belum ada perangkat terdaftar untuk akun ini';
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => config('push.subject'),
                    'publicKey' => config('push.public'),
                    'privateKey' => config('push.private'),
                ],
            ], [], new Client(['timeout' => 5]));

            $isi = json_encode([
                'judul' => $notifikasi->judul,
                'isi' => Str::limit((string) $notifikasi->isi, 150),
                'link' => route('notifikasi.buka', $notifikasi, false),
            ], JSON_UNESCAPED_UNICODE);

            foreach ($daftar as $item) {
                $webPush->queueNotification(Subscription::create([
                    'endpoint' => $item->endpoint,
                    'publicKey' => $item->public_key,
                    'authToken' => $item->auth_token,
                    'contentEncoding' => $item->content_encoding,
                ]), $isi, ['urgency' => 'high']);
            }

            $pesan = [];

            foreach ($webPush->flush() as $laporan) {
                $pesan[] = $laporan->isSuccess() ? 'TERKIRIM' : 'GAGAL: '.$laporan->getReason();

                if ($laporan->isSubscriptionExpired()) {
                    static::where('endpoint_hash', hash('sha256', $laporan->getEndpoint()))->delete();
                }
            }

            static::$hasil = implode(' | ', $pesan);
        } catch (Throwable $e) {
            static::$hasil = 'ERROR: '.$e->getMessage();
            report($e);
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}