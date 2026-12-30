<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class LiburNasional
{
    private const ALAMAT = 'https://calendar.google.com/calendar/ical/id.indonesian%23holiday%40group.v.calendar.google.com/public/basic.ics';

    private static ?array $data = null;

    public static function semua(): array
    {
        return static::$data ??= static::muat();
    }

    private static function muat(): array
    {
        if (! Cache::has('libur-baru')) {
            try {
                $hasil = static::baca(Http::timeout(5)->get(self::ALAMAT)->throw()->body());

                if ($hasil) {
                    Cache::forever('libur-nasional', $hasil);
                }

                Cache::put('libur-baru', true, now()->addDay());
            } catch (Throwable $e) {
                report($e);
                Cache::put('libur-baru', true, now()->addHour());
            }
        }

        return Cache::get('libur-nasional', []);
    }

    private static function baca(string $isi): array
    {
        $isi = preg_replace('/\r?\n[ \t]/', '', $isi);
        $hasil = [];

        foreach (explode('BEGIN:VEVENT', $isi) as $acara) {
            if (! preg_match('/DTSTART;VALUE=DATE:(\d{4})(\d{2})(\d{2})/', $acara, $tanggal)
                || ! preg_match('/SUMMARY:([^\r\n]+)/', $acara, $nama)) {
                continue;
            }

            if (preg_match('/DESCRIPTION:(Perayaan|Observance)/i', $acara)) {
                continue;
            }

            $hasil["$tanggal[1]-$tanggal[2]-$tanggal[3]"] = str_replace('\\,', ',', trim($nama[1]));
        }

        ksort($hasil);

        return $hasil;
    }
}