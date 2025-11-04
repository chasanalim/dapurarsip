<?php

namespace App\Providers;

use App\Extensions\YiiDbSessionHandler;
use Illuminate\Support\Facades\Session;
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
        Session::extend('yiidb', function ($app) {
            return new YiiDbSessionHandler(
                $app['config']['session.lifetime']
            );
        });
    }
}
