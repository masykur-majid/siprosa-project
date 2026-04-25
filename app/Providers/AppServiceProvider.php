<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentColor;
use Filament\Support\Colors\Color;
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
        FilamentColor::register([
            'custom-red' => Color::hex('#EC008C'),
        ]);
    }
}
