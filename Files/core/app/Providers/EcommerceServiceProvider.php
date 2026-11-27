<?php

namespace App\Providers;

use App\Ecommerce\Engine;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class EcommerceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(Engine::class, function ($app) {
            return new Engine();
        });

        $this->app->alias(Engine::class, 'ecommerce.engine');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        
    }
}
