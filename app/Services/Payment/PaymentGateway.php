<?php

namespace App\Services\Payment;

use App\Exceptions\CheckoutException;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /** Does this driver handle the method ("card" or "paypal")? Cash on delivery needs no gateway. */
    public function supports(string $method): bool;

    /** True when the card form of our own page is used, false when the card is entered on the provider's page. */
    public function collectsCardOnSite(): bool;

    /**
     * Charge a card entered on our page.
     *
     * @param  array{name: string, number: string, expiry: string, cvc: string}  $card
     */
    public function charge(array $card, float $amount): PaymentResult;

    /**
     * Start a payment on the provider's page.
     *
     * @throws CheckoutException when the provider cannot be reached
     */
    public function begin(string $method, float $amount, string $returnUrl, string $cancelUrl): PendingPayment;

    /** Confirm (capture) the payment once the customer returns from the provider's page. */
    public function complete(PendingPayment $pending, Request $request): PaymentResult;
}
