<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || (bool) env('VERCEL', false)) {
            URL::forceScheme('https');
        }

        RateLimiter::for('report-submissions', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by($request->ip() ?: 'anonymous')
                ->response(function () {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'target_input' => 'Terlalu banyak pengiriman laporan dalam waktu singkat. Mohon tunggu 1 menit sebelum mengirim kembali.',
                        ]);
                });
        });

        RateLimiter::for('threat-checker', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip() ?: 'anonymous');
        });
    }
}
