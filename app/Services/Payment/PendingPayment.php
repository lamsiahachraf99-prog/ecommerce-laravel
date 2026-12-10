<?php

namespace App\Services\Payment;

/**
 * A payment that was started on an external page (PayPal, Stripe Checkout)
 * and is waiting for the customer to come back. Kept in the session.
 */
final class PendingPayment
{
    public function __construct(
        public readonly string $method,
        public readonly string $token,
        public readonly string $redirectUrl,
        public readonly float $amount,
    ) {}

    public function toArray(): array
    {
        return [
            'method' => $this->method,
            'token' => $this->token,
            'redirect_url' => $this->redirectUrl,
            'amount' => $this->amount,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['method'],
            (string) $data['token'],
            (string) $data['redirect_url'],
            (float) $data['amount'],
        );
    }
}
