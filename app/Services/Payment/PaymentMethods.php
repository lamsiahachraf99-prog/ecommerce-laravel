<?php

namespace App\Services\Payment;

use App\Models\Order;

class PaymentMethods
{
    /**
     * Methods the customer can choose with the active driver
     * (key => label). Cash on delivery is always available.
     *
     * @return array<string, string>
     */
    public static function available(PaymentGateway $gateway): array
    {
        return array_filter(
            Order::PAYMENT_METHODS,
            fn (string $label, string $key) => $key === 'cod' || $gateway->supports($key),
            ARRAY_FILTER_USE_BOTH,
        );
    }
}
