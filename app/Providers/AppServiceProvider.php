<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Catch N+1 queries and typos in attribute names during development.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Most hosts sit behind a proxy; set TRUSTED_PROXIES there.
        if ($proxies = config('app.trusted_proxies')) {
            TrustProxies::at($proxies);
        }
    }
}
