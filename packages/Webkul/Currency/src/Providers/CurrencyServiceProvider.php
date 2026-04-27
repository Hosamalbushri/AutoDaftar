<?php

namespace Webkul\Currency\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Webkul\Currency\Services\CurrencyService;
use Webkul\Currency\Services\CurrencySettingsService;

class CurrencyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/currency.php', 'currency');

        $this->app->singleton(CurrencySettingsService::class);
        $this->app->singleton(CurrencyService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(Router $router): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
