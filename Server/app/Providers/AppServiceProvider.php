<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SmsApiService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(SmsApiService::class, function () {
            return new SmsApiService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
