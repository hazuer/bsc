<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['components.layout', 'site.*'], function ($view) {
            $view->with('site', fn (string $key, mixed $default = null) => Setting::get($key, $default));
        });

        View::composer('components.layout', function ($view) {
            $view->with('footerServices', Service::visible()->where('is_featured', true)->limit(6)->get());
        });
    }
}
