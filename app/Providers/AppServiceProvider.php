<?php

namespace App\Providers;

use App\Listeners\StripeWebhookListener;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Events\WebhookReceived;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Registrar el listener de Stripe/Cashier para webhooks
        Event::listen(WebhookReceived::class, [StripeWebhookListener::class, 'handle']);
    }
}
