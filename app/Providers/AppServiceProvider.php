<?php

namespace App\Providers;

use App\Support\SiteCache;
use Illuminate\Support\Facades\Event;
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
        Event::listen('eloquent.saved: *', fn () => SiteCache::forgetAll());
        Event::listen('eloquent.deleted: *', fn () => SiteCache::forgetAll());
        Event::listen('eloquent.restored: *', fn () => SiteCache::forgetAll());
    }
}
