<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            if (!$this->app->runningInConsole()) {
                $this->ensureDatabaseMigrated();
            }
        }
    }

    private function ensureDatabaseMigrated(): void
    {
        $flagPath = storage_path('framework/auto_migrated.flag');
        if (file_exists($flagPath)) {
            return;
        }

        try {
            Artisan::call('migrate', ['--force' => true]);

            if (User::count() === 0) {
                Artisan::call('db:seed', ['--force' => true]);
            }

            @file_put_contents($flagPath, (string) time());
        } catch (Throwable $e) {
            Log::warning('Auto-migrate skipped/deferred: ' . $e->getMessage());
        }
    }
}
