<?php

namespace Multek\Nps;

use Illuminate\Support\ServiceProvider;

class NpsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/nps.php', 'nps');

        $this->app->singleton(NpsManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/nps.php' => config_path('nps.php'),
            ], 'nps-config');

            $this->publishes([
                __DIR__.'/../database/migrations/' => database_path('migrations'),
            ], 'nps-migrations');
        }

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (config('nps.routes_enabled', false)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        }
    }
}
