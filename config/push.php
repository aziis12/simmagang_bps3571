<?php

return [
    'public' => env('VAPID_PUBLIC_KEY'),
    'private' => env('VAPID_PRIVATE_KEY'),
    'subject' => env('VAPID_SUBJECT', 'mailto:bps3571@bps.go.id'),
];