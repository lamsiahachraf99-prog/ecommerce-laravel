<?php

namespace App\Providers;

use App\Services\Payment\PayPalGateway;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulatedGateway;
use App\Services\Payment\StripeGateway;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // The payment driver is chosen with PAYMENT_DRIVER in .env (see config/payment.php).
        $this->app->bind(PaymentGateway::class, fn () => match (config('payment.driver', 'simulated')) {
            'simulated' => new SimulatedGateway(),
            'stripe' => new StripeGateway(config('payment.stripe')),
            'paypal' => new PayPalGateway(config('payment.paypal')),
            default => throw new InvalidArgumentException(
                'Unknown PAYMENT_DRIVER "'.config('payment.driver').'". Use simulated, stripe or paypal.'
            ),
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void 
    {
        Gate::define('access-admin', fn ($user) => $user->role === 'admin');
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
