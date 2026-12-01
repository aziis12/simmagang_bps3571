<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekPersetujuan
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()->magangAktif()?->setuju_lokasi_pada) {
            abort(403, 'Setujui penggunaan lokasi terlebih dahulu.');
        }

        return $next($request);
    }
}