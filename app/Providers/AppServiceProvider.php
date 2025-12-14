<?php

namespace App\Providers;
use App\Models\Hospital;
use App\Observers\HospitalObserver;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
            Hospital::observe(HospitalObserver::class);
    }
}
