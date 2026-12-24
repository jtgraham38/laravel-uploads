<?php

declare(strict_types=1);

namespace jtgraham38\LaravelUploads\Tests;

use jtgraham38\laravel\uploads\UploadsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            UploadsServiceProvider::class,
        ];
    }

    /**
     * Load the package uploads migration into the Testbench database.
     */
    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
