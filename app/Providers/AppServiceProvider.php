<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $username = Str::lower(trim((string) $request->input('username')));

            return [
                // Longgar per IP, agar kantor satu jaringan tidak saling mengunci.
                Limit::perMinute(30)->by('ip:'.$request->ip()),
                // Ketat untuk kombinasi username + IP.
                Limit::perMinute(5)->by('pair:'.$username.'|'.$request->ip()),
                // Menahan tebakan password terdistribusi terhadap satu akun.
                Limit::perMinutes(10, 20)->by('user:'.$username),
            ];
        });

        RateLimiter::for('mailtrap', function (object $job) {
            if (config('queue.default') === 'sync') {
                return Limit::none();
            }

            // Mailtrap Sandbox Free membatasi 1 email per 10 detik.
            return Limit::perSecond(1, 11)->by('mailtrap-sandbox');
        });
    }
}
