<?php

namespace App\Services\Payment;

use App\Exceptions\CheckoutException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Stripe Checkout in test mode (card payments).
 * The card is typed on Stripe's page, so no card data reaches this server.
 * Docs: https://docs.stripe.com/payments/checkout
 */
class StripeGateway implements PaymentGateway
{
    private const API = 'https://api.stripe.com/v1';

    public function __construct(private array $config) {}

    public function supports(string $method): bool
    {
        return $method === 'card';
    }

    public function collectsCardOnSite(): bool
    {
        return false;
    }

    public function charge(array $card, float $amount): PaymentResult
    {
        return PaymentResult::failed('Cards are entered on the Stripe page with this driver.');
    }

    public function begin(string $method, float $amount, string $returnUrl, string $cancelUrl): PendingPayment
    {
        try {
            $response = Http::withToken((string) $this->config['secret'])
                ->asForm()
                ->post(self::API.'/checkout/sessions', [
                    'mode' => 'payment',
                    'success_url' => $returnUrl.'?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => $cancelUrl,
                    'line_items' => [[
                        'quantity' => 1,
                        'price_data' => [
                            'currency' => $this->config['currency'],
                            'unit_amount' => $this->minorUnits($amount),
                            'product_data' => ['name' => config('app.name').' order'],
                        ],
                    ]],
                ]);
        } catch (ConnectionException) {
            throw new CheckoutException('Stripe cannot be reached right now. Please try again.');
        }

        if (! $response->successful() || ! $response->json('url')) {
            throw new CheckoutException('Stripe refused to start the payment. Check STRIPE_SECRET and STRIPE_CURRENCY.');
        }

        return new PendingPayment('card', (string) $response->json('id'), (string) $response->json('url'), $amount);
    }

    public function complete(PendingPayment $pending, Request $request): PaymentResult
    {
        $sessionId = (string) $request->query('session_id');

        if ($sessionId === '' || ! hash_equals($pending->token, $sessionId)) {
            return PaymentResult::failed('The payment session does not match.');
        }

        try {
            $response = Http::withToken((string) $this->config['secret'])
                ->get(self::API.'/checkout/sessions/'.$sessionId);
        } catch (ConnectionException) {
            return PaymentResult::failed('Stripe cannot be reached to confirm the payment.');
        }

        if (! $response->successful()) {
            return PaymentResult::failed('The payment could not be confirmed.');
        }

        if ($response->json('payment_status') !== 'paid') {
            return PaymentResult::failed('The payment was not completed.');
        }

        if ((int) $response->json('amount_total') !== $this->minorUnits($pending->amount)) {
            return PaymentResult::failed('The paid amount does not match the order.');
        }

        return PaymentResult::ok((string) ($response->json('payment_intent') ?? $sessionId));
    }

    private function minorUnits(float $amountInMad): int
    {
        return (int) round($amountInMad * $this->config['rate'] * 100);
    }
}
