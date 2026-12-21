<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('App\Repositories\Contracts\UserRepositoryInterface',
        'App\Repositories\Eloquent\UserRepository');

        $this->app->bind('App\Repositories\Contracts\PermissionRepositoryInterface',
        'App\Repositories\Eloquent\PermissionRepository');

        $this->app->bind('App\Repositories\Contracts\RoleRepositoryInterface',
        'App\Repositories\Eloquent\RoleRepository');

        $this->app->bind('App\Repositories\Contracts\ProfileRepositoryInterface',
        'App\Repositories\Eloquent\ProfileRepository');

        $this->app->bind('App\Repositories\Contracts\PostRepositoryInterface',
        'App\Repositories\Eloquent\PostRepository');

        $this->app->bind('App\Repositories\Contracts\CommentRepositoryInterface',
        'App\Repositories\Eloquent\CommentRepository');

        $this->app->bind('App\Repositories\Contracts\SliderRepositoryInterface',
        'App\Repositories\Eloquent\SliderRepository');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Vite::useManifestFilename('.vite/manifest.json');
        Paginator::useBootstrapFive();

        Blade::component('views\\components\\alert', Alert::class);
        Blade::component('views\\components\\breadcrumb', Breadcrumb::class);
        Blade::component('views\\components\\search', Search::class);
        Blade::component('views\\components\\table', Table::class);
    }
}
