<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            require base_path('routes/web.php');
            require base_path('routes/api.php');
        });
    }

    protected function configureRateLimiting(): void
    {
        // Limita intentos de compra por usuario y por oferta
        RateLimiter::for('compras', function (Request $request) {
            $userKey  = optional($request->user())->id ?? $request->ip();
            // Si tu ruta es /offers/{offer}/buy con Route Model Binding:
            $offerId  = optional($request->route('offer'))->id ?? $request->route('offer');

            return [
                // 10 intentos por minuto por usuario+oferta
                Limit::perMinute(10)->by($userKey.'|offer:'.$offerId),
                // 30 intentos por hora por usuario (cualquier oferta)
                Limit::perHour(30)->by($userKey),
            ];
        });
    }
}
