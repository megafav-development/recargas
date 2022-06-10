<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;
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
        // if ($this->app->environment('local')) {
        //     $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        //     $this->app->register(TelescopeServiceProvider::class);
        // }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(Charts $charts)
    {
        Http::macro('notification', function ($merchant, $request) {
            $date = date('Y-m-d\TH:i:s\Z');
            return Http::withHeaders([
                'X-Date' => $date,
                'Authorization' => hash_hmac('sha256', $merchant->api_key . $date . json_encode($request), $merchant->api_secret),
                'Content-Type' => 'application/json'
            ])->timeout(20);
        });

        $charts->register([
            \App\Charts\Employee\OrdersPerDayChart::class,
            \App\Charts\Admin\OrdersPerDayChart::class,
            \App\Charts\Admin\EmployeeOrdersCount::class,
        ]);
    }
}
