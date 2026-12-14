<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        if ($this->app->environment('production') || $this->isVercelEnvironment()) {
            URL::forceScheme('https');
        }

        $this->bootstrapVercelSqliteFallback();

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

    /**
     * Determine whether the application is running inside a Vercel serverless environment.
     */
    private function isVercelEnvironment(): bool
    {
        return isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL') !== false;
    }

    /**
     * Automatically initialize and seed the ephemeral /tmp SQLite database on Vercel
     * when no external database (PostgreSQL/MySQL) is configured.
     */
    private function bootstrapVercelSqliteFallback(): void
    {
        if ($this->app->runningInConsole() || ! $this->isVercelEnvironment()) {
            return;
        }

        if (config('database.default') !== 'sqlite') {
            return;
        }

        $sqlitePath = '/tmp/database.sqlite';
        $readyMarker = '/tmp/.vercel_sqlite_seeded';
        $lockPath = '/tmp/.vercel_sqlite_init.lock';

        if (config('database.connections.sqlite.database') !== $sqlitePath) {
            config(['database.connections.sqlite.database' => $sqlitePath]);
            DB::purge('sqlite');
        }

        if (is_file($readyMarker) && is_file($sqlitePath) && filesize($sqlitePath) > 0) {
            return;
        }

        $lockHandle = @fopen($lockPath, 'c');

        try {
            if ($lockHandle !== false) {
                flock($lockHandle, LOCK_EX);
            }

            if (is_file($readyMarker) && is_file($sqlitePath) && filesize($sqlitePath) > 0) {
                return;
            }

            if (! is_file($sqlitePath)) {
                @touch($sqlitePath);
            }

            if (! Schema::hasTable('reports')) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('reports') && DB::table('reports')->count() === 0) {
                Artisan::call('db:seed', ['--force' => true]);
            }

            @file_put_contents($readyMarker, (string) time());
        } catch (Throwable $exception) {
            Log::warning('Vercel SQLite auto-bootstrap failed: '.$exception->getMessage());
        } finally {
            if ($lockHandle !== false) {
                flock($lockHandle, LOCK_UN);
                fclose($lockHandle);
            }
        }
    }
}
