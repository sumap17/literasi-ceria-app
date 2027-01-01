<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $forwardedHost = request()->header('X-Forwarded-Host') ?: request()->header('X-Original-Host');
        $host = (string) ($forwardedHost ?: request()->getHost());

        if (
            request()->header('X-Forwarded-Proto') === 'https'
            || str_contains($host, 'devtunnels.ms')
            || str_contains($host, 'trycloudflare.com')
            || str_contains($host, 'ngrok')
        ) {
            URL::forceScheme('https');
        }
    }
}
