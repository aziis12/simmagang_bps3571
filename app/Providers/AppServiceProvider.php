<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.admin', 'layouts.mahasiswa'], function ($view) {
            $user = auth()->user();

            $user->notifikasi()
                ->whereNull('dibaca_pada')
                ->where('link', request()->getPathInfo())
                ->update(['dibaca_pada' => now()]);

            $view->with('badge', Notifikasi::hitungBadge($user));
        });
    }
}