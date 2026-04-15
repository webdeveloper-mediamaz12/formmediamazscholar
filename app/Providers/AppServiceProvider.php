<?php

namespace App\Providers;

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
        $caBundlePath = '/etc/ssl/cert.pem';
        $configuredOpenSslCaFile = (string) ini_get('openssl.cafile');
        $configuredCurlCaInfo = (string) ini_get('curl.cainfo');

        if (is_file($caBundlePath)) {
            if ($configuredOpenSslCaFile === '' || ! is_file($configuredOpenSslCaFile)) {
                ini_set('openssl.cafile', $caBundlePath);
            }

            if ($configuredCurlCaInfo === '' || ! is_file($configuredCurlCaInfo)) {
                ini_set('curl.cainfo', $caBundlePath);
            }
        }
    }
}
