<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped('site', fn () => Setting::makeDefault());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['components.layouts.*', 'partials.*', 'home', 'price', 'contacts', 'procedures.*'],
            fn ($view) => $view->with('site', Setting::current()),
        );
    }
}
