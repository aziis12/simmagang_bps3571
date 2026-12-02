<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('push:kunci', function () {
    $kunci = VAPID::createVapidKeys();

    $this->line('VAPID_PUBLIC_KEY='.$kunci['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$kunci['privateKey']);
})->purpose('Buat kunci VAPID untuk Web Push');