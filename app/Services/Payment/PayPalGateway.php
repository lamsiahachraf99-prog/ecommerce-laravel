<?php

namespace App\Services\Payment;

use App\Exceptions\CheckoutException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * PayPal sandbox (Orders API v2).
 * PayPal does not accept MAD, so the amount is converted with PAYPAL_RATE.
 * Docs: https://developer.paypal.com/docs/api/orders/v2/
 */
class PayPalGateway implements PaymentGateway
{
    public function __construct(private array $config) {}

    public function supports(string $method): bool
    {
        return $method === 'paypal';
    }

    public function collectsCardOnSite(): bool
    {
        return false;
    }

    public function charge(array $card, float $amount): PaymentResult
    {
        return PaymentResult::failed('Card payments are not available with this driver.');
    }

    public function begin(string $method, float $amount, string $returnUrl, string $cancelUrl): PendingPayment
    {
        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->post($this->baseUrl().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'amount' => [
                            'currency_code' => $this->config['currency'],
                            'value' => $this->convert($amount),
                        ],
                    ]],
                    'application_context' => [
                        'return_url' => $returnUrl,
                        'cancel_url' => $cancelUrl,
                        'user_action' => 'PAY_NOW',
                    ],
                ]);
        } catch (ConnectionException) {
            throw new CheckoutException('PayPal cannot be reached right now. Please try again.');
        }

        $approveUrl = collect($response->json('links', []))
            ->first(fn (array $link) => in_array($link['rel'] ?? '', ['approve', 'payer-action'], true))['href'] ?? null;

        if (! $response->successful() || ! $approveUrl) {
            throw new CheckoutException('PayPal refused to start the payment.');
        }

        return new PendingPayment('paypal', (string) $response->json('id'), $approveUrl, $amount);
    }

    public function complete(PendingPayment $pending, Request $request): PaymentResult
    {
        $token = (string) $request->query('token');

        if ($token === '' || ! hash_equals($pending->token, $token)) {
            return PaymentResult::failed('The PayPal order does not match.');
        }

        try {
            $response = Http::withToken($this->accessToken())
                ->withBody('{}', 'application/json')
                ->post($this->baseUrl().'/v2/checkout/orders/'.$token.'/capture');
        } catch (ConnectionException|CheckoutException) {
            return PaymentResult::failed('PayPal cannot be reached to confirm the payment.');
        }

        if ($response->json('status') !== 'COMPLETED') {
            return PaymentResult::failed('The PayPal payment was not completed.');
        }

        return PaymentResult::ok((string) ($response->json('purchase_units.0.payments.captures.0.id') ?? $token));
    }

    private function accessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth((string) $this->config['client_id'], (string) $this->config['secret'])
            ->post($this->baseUrl().'/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        if (! $response->successful() || ! $response->json('access_token')) {
            throw new CheckoutException('PayPal login failed. Check PAYPAL_CLIENT_ID and PAYPAL_SECRET.');
        }

        return (string) $response->json('access_token');
    }

    private function baseUrl(): string
    {
        return $this->config['mode'] === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    private function convert(float $amountInMad): string
    {
        return number_format($amountInMad * $this->config['rate'], 2, '.', '');
    }
}
