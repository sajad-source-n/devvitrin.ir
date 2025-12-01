<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use PhpParser\Node\Scalar\MagicConst\Dir;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->usePublicPath(__DIR__.'/../../public_html');


        $this->app->bind(\App\Repositories\Contracts\ProductRepositoryInterface::class, \App\Repositories\Eloquent\ProductRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ProductCRepositoryInterface::class, \App\Repositories\Eloquent\ProductCRepository::class);
        $this->app->bind(\App\Repositories\Contracts\CategoriesRepositoryInterface::class, \App\Repositories\Eloquent\CategoriesRepository::class);
        $this->app->bind(\App\Repositories\Contracts\CityRepositoryInterface::class, \App\Repositories\Eloquent\CityRepository::class);
        $this->app->bind(\App\Repositories\Contracts\StataRepositoryInterface::class, \App\Repositories\Eloquent\StateRepository::class);
        $this->app->bind(\App\Repositories\Contracts\CountryRepositoryInterface::class, \App\Repositories\Eloquent\CountryRepository::class);
        $this->app->bind(\App\Repositories\Contracts\DeliverRepositoryInterface::class, \App\Repositories\Eloquent\DeliverRepository::class);
    }

    public function boot(): void
    {
        // اینجا alias اسپیتی را override می‌کنیم

        /** @var Router $router */
        $router = $this->app['router'];

        // override **کامل** پرمیژن Spatie
        $router->aliasMiddleware('permission', \App\Http\Middleware\PermissionRedirect::class);

        // اگر role و role_or_permission Spatie را هم خواستی override کنی:
        // $router->aliasMiddleware('role', \Spatie\Permission\Middleware\RoleMiddleware::class);
        // $router->aliasMiddleware('role_or_permission', \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class);
    }
}
