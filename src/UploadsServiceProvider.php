<?php

declare(strict_types=1);

namespace jtgraham38\laravel\uploads;

use Illuminate\Support\ServiceProvider;

class UploadsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package defaults so the host app can override uploads.* values.
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-uploads.php', 'uploads');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publishing is a console-only concern.
        if (! $this->app->runningInConsole()) {
            return;
        }

        // Allow the host app to publish and edit the package config.
        $this->publishes([
            __DIR__.'/../config/laravel-uploads.php' => config_path('uploads.php'),
        ], ['laravel-uploads', 'laravel-uploads-config']);

        // Allow the host app to publish the uploads table migration.
        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['laravel-uploads', 'laravel-uploads-migrations']);
    }
}
