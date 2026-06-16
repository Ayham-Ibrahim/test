<?php

namespace App\Providers;

use App\Services\TaxCalculator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->singleton(TaxCalculator::class, function ($app) {
            return new TaxCalculator();
        });

        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
