<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Read\Services\ServiceReadRepositoryInterface::class, \App\Repositories\Read\Services\ServiceReadRepository::class);
        $this->app->bind(\App\Repositories\Read\Booking\BookingReadRepositoryInterface::class, \App\Repositories\Read\Booking\BookingReadRepository::class);
        $this->app->bind(\App\Repositories\Write\Booking\BookingWriteRepositoryInterface::class, \App\Repositories\Write\Booking\BookingWriteRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
