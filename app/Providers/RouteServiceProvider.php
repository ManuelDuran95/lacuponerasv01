<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // En esta aplicación las rutas y rate limiters
        // se configuran en bootstrap/app.php
    }
}
