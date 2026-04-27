<?php

namespace Webkul\Web\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Web\Http\Middleware\AuthenticateEmployee;

class WebServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();
    }

    /**
     * Bootstrap services.
     */
    public function boot(Router $router): void
    {
        $router->aliasMiddleware('employee.auth', AuthenticateEmployee::class);

        /**
         * Keep this middleware group aligned with the Shop package style.
         * We only use available middlewares in this CRM codebase.
         */
        $router->middlewareGroup('web-ui', [
            'web',
            'admin_locale',
        ]);

        Route::middleware(['web-ui'])->group(__DIR__.'/../Routes/web.php');
        Route::middleware(['web-ui'])->group(__DIR__.'/../Routes/api.php');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'web');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'web');

        Paginator::defaultView('web::partials.pagination');
        Paginator::defaultSimpleView('web::partials.pagination');

        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', 'web');

        $this->publishes([
            __DIR__.'/../Resources/assets' => public_path('vendor/web/assets'),
        ], 'web-assets');

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->app->register(EventServiceProvider::class);

        $this->app->register(ModuleServiceProvider::class);
    }

    /**
     * Register package config.
     */
    protected function registerConfig(): void
    {
        if (file_exists(dirname(__DIR__).'/Config/menu.php')) {
            $this->mergeConfigFrom(
                dirname(__DIR__).'/Config/menu.php',
                'menu.customer'
            );
        }
    }
}
