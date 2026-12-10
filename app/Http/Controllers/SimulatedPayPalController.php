<?php

namespace App\Http\Controllers;

use App\Services\Payment\PendingPayment;

/**
 * Fake "PayPal approval" page, only used by the simulated driver.
 */
class SimulatedPayPalController extends Controller
{
    public function show(string $token)
    {
        $pending = $this->pending($token);

        return view('payments.simulated-paypal', [
            'token' => $token,
            'amount' => $pending->amount,
        ]);
    }

    public function approve(string $token)
    {
        $this->pending($token);

        session(['payment.simulated.approved.'.$token => true]);

        return redirect()->route('checkout.return', ['token' => $token]);
    }

    public function cancel(string $token)
    {
        $this->pending($token);

        return redirect()->route('checkout.cancel');
    }

    private function pending(string $token): PendingPayment
    {
        abort_unless(config('payment.driver') === 'simulated', 404);

        $data = session('payment.pending');

        abort_unless(is_array($data) && hash_equals((string) ($data['token'] ?? ''), $token), 404);

        return PendingPayment::fromArray($data);
    }
}
