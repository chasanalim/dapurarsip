<?php

namespace App\Providers;

use App\Auth\YiiUserProvider;
use App\Extensions\YiiDbSessionHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /**
         * SESSION HANDLER (YII DB SESSION)
         */
        Session::extend('yiidb', function ($app) {
            $lifetime = config('session.lifetime');

            return new YiiDbSessionHandler($lifetime);
        });

        /**
         * AUTH PROVIDER (YII USER PROVIDER)
         */
        Auth::provider('yii', function ($app, array $config) {
            return new YiiUserProvider;
        });

        Schema::defaultStringLength(191);
    }
}
