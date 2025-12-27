<?php

use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return 'Central Domain - If you see this on a tenant subdomain, tenancy is broken.';
        });

        require __DIR__.'/auth.php';
    });
}
