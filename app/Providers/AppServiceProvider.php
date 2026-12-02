<?php

namespace App\Providers;

use App\Models\{Conversation, Dispute, MarketplaceReview, Order, Product, Review, Store};
use App\Policies\{ConversationPolicy, DisputePolicy, OrderPolicy, ProductPolicy, ReviewPolicy, StorePolicy};
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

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
        // Memaksa penggunaan HTTPS pada production (Railway)
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Mail::extend('brevo', function (array $config = []) {
            return (new BrevoTransportFactory)->create(
                new Dsn('brevo+api', 'default', $config['key'] ?? config('services.brevo.key'))
            );
        });

        Gate::policy(Store::class, StorePolicy::class);
        Gate::policy(Conversation::class, ConversationPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Dispute::class, DisputePolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(MarketplaceReview::class, ReviewPolicy::class);
    }
}
