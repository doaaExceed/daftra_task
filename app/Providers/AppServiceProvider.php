<?php

namespace App\Providers;

use App\Events\LowStockDetected;
use App\Listeners\SendLowStockNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services and register event listeners.
     */
    public function boot(): void
    {
        Event::listen(LowStockDetected::class, SendLowStockNotification::class);
    }
}
