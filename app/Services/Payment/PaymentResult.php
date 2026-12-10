<?php

namespace App\Services\Payment;

/** Outcome of a payment attempt. Never contains card data. */
final class PaymentResult
{
    private function __construct(
        public readonly bool $success,
        public readonly ?string $reference = null,
        public readonly ?string $message = null,
    ) {}

    public static function ok(string $reference): self
    {
        return new self(true, $reference);
    }

    public static function failed(string $message): self
    {
        return new self(false, null, $message);
    }
}
