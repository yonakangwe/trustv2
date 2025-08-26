<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use ConsoleTVs\Charts\Registrar as Charts;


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
    public function boot(Charts $charts)
    {
        $charts->register([
          \App\Charts\T11ApplicationsChartPerMonth::class,
          \App\Charts\T12ApplicationsChartPerMonth::class,
          \App\Charts\T13ApplicationsChartPerMonth::class,
          \App\Charts\T14ApplicationsChartPerMonth::class,
          \App\Charts\T16ApplicationsChartPerMonth::class,
          \App\Charts\T17ApplicationsChartPerMonth::class,
        ]);


        Schema::defaultStringLength(191);
    }
}
