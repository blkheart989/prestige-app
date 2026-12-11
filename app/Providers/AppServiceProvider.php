<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Load helper functions — does NOT depend on composer autoload,
        // so it survives fresh clones, deploys, and forgotten dump-autoload.
        $helper = app_path('Helpers/settings.php');
        if (is_file($helper)) {
            require_once $helper;
        }
    }

    public function boot(): void
    {
        //
    }
}