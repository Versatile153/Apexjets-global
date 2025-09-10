<?php

namespace App\Providers;
   use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Services\HotelService;
use App\Services\AmadeusService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

public function register()
{
    $this->app->singleton(HotelService::class, function ($app) {
        return new HotelService($app->make(AmadeusService::class));
    });
}

    /**
     * Bootstrap any application services.
     */


public function boot()
{
    Schema::defaultStringLength(191);
}

}
