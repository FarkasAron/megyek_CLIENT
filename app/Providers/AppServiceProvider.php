<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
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
        // Http::api() – a REST API közös alapbeállításai (cím + JSON fejléc).
        Http::macro('api', function () {
            return Http::withHeaders(['Accept' => 'application/json'])
                ->baseUrl(rtrim(config('services.api.base_uri'), '/'));
        });
    }
}
