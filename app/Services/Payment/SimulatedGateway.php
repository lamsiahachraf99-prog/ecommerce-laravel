<?php

namespace App\Services\Payment;

use App\Exceptions\CheckoutException;
use Illuminate\Http\Request;

/**
 * Fake gateway so the project runs without any payment account.
 *
 * Card: every valid number succeeds except the test numbers below.
 * PayPal: redirects to a fake approval page (see SimulatedPayPalController).
 */
class SimulatedGateway implements PaymentGateway
{
    /** Test card number => message shown to the customer. */
    public const DECLINED_CARDS = [
        '4000000000000002' => 'Your card was declined.',
        '4000000000009995' => 'Your card has insufficient funds.',
        '4000000000000069' => 'Your card has expired.',
        '4000000000000127' => 'Your card security code is incorrect.',
    ];

    public function supports(string $method): bool
    {
        return in_array($method, ['card', 'paypal'], true);
    }

    public function collectsCardOnSite(): bool
    {
        return true;
    }

    public function charge(array $card, float $amount): PaymentResult
    {
        $digits = preg_replace('/\D/', '', $card['number']);

        if (isset(self::DECLINED_CARDS[$digits])) {
            return PaymentResult::failed(self::DECLINED_CARDS[$digits]);
        }

        return PaymentResult::ok('SIM-CARD-'.strtoupper(bin2hex(random_bytes(5))));
    }

    public function begin(string $method, float $amount, string $returnUrl, string $cancelUrl): PendingPayment
    {
        if ($method !== 'paypal') {
            throw new CheckoutException('This payment method is not available.');
        }

        $token = bin2hex(random_bytes(16));

        return new PendingPayment('paypal', $token, route('simulated.paypal.show', $token), $amount);
    }

    public function complete(PendingPayment $pending, Request $request): PaymentResult
    {
        $approved = session()->pull('payment.simulated.approved.'.$pending->token, false);

        if (! $approved || ! hash_equals($pending->token, (string) $request->query('token'))) {
            return PaymentResult::failed('The PayPal payment was not approved.');
        }

        return PaymentResult::ok('SIM-PAYPAL-'.strtoupper(bin2hex(random_bytes(5))));
    }
}
