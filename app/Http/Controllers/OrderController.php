<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\PaymentMethods;
use App\Services\Payment\PaymentResult;
use App\Services\Payment\PendingPayment;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(private PaymentGateway $gateway) {}

    /** My orders. */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->withCount('items')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    /** Checkout page: order summary + choice of payment method. */
    public function create()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('checkout.create', [
            'items' => $items,
            'total' => $total,
            'methods' => PaymentMethods::available($this->gateway),
            'collectsCard' => $this->gateway->collectsCardOnSite(),
            'driver' => config('payment.driver'),
        ]);
    }

    /** "Place order". */
    public function store(CheckoutRequest $request)
    {
        $method = $request->validated('payment_method');
        $user = $request->user();

        try {
            // PayPal (and Stripe Checkout): the order is only created after the customer comes back and pays.
            if ($method === 'paypal' || ($method === 'card' && ! $this->gateway->collectsCardOnSite())) {
                return $this->startExternalPayment($user, $method);
            }

            $pay = $method === 'card'
                ? fn (float $total) => $this->chargeCard($request, $total)
                : null; // cash on delivery: nothing to pay now

            $order = $this->placeOrder($user, $method, $pay);
        } catch (CheckoutException $e) {
            // Only the method and the name are flashed. Card number, expiry and CVC never go back to the session.
            return redirect()->route('checkout.create')
                ->withErrors(['payment' => $e->getMessage()])
                ->withInput($request->only('payment_method', 'card_name'));
        }

        return $this->orderPlaced($order);
    }

    /** The customer comes back from PayPal / Stripe. */
    public function complete(Request $request)
    {
        $data = session('payment.pending');

        if (! is_array($data)) {
            return redirect()->route('cart.index')
                ->withErrors(['payment' => 'No payment is waiting for confirmation.']);
        }

        $pending = PendingPayment::fromArray($data);

        try {
            $order = $this->placeOrder($request->user(), $pending->method, function (float $total) use ($pending, $request) {
                if (abs($total - $pending->amount) > 0.001) {
                    throw new CheckoutException('Your cart changed during the payment. Nothing was charged, please try again.');
                }

                $result = $this->gateway->complete($pending, $request);

                if (! $result->success) {
                    throw new CheckoutException($result->message ?? 'The payment failed.');
                }

                return $result;
            });
        } catch (CheckoutException $e) {
            session()->forget('payment.pending');

            return redirect()->route('checkout.create')->withErrors(['payment' => $e->getMessage()]);
        }

        session()->forget('payment.pending');

        return $this->orderPlaced($order);
    }

    /** The customer pressed "Cancel" on the PayPal / Stripe page. */
    public function cancel()
    {
        session()->forget('payment.pending');

        return redirect()->route('checkout.create')
            ->withErrors(['payment' => 'The payment was cancelled. Your cart has not been changed.']);
    }

    private function startExternalPayment(User $user, string $method)
    {
        // Same checks as the real order, but nothing is saved yet.
        $cart = Cart::where('user_id', $user->id)->first();
        $total = $this->total($this->cartLines($cart, lock: false));

        $pending = $this->gateway->begin($method, $total, route('checkout.return'), route('checkout.cancel'));

        session(['payment.pending' => $pending->toArray()]);

        return redirect()->away($pending->redirectUrl);
    }

    private function chargeCard(CheckoutRequest $request, float $total): PaymentResult
    {
        $result = $this->gateway->charge([
            'name' => $request->validated('card_name'),
            'number' => $request->validated('card_number'),
            'expiry' => $request->validated('card_expiry'),
            'cvc' => $request->validated('card_cvc'),
        ], $total);

        if (! $result->success) {
            throw new CheckoutException($result->message ?? 'Your card was declined.');
        }

        return $result;
    }

    /**
     * Creates the order in one transaction: stock re-check with a lock, payment,
     * order + items (price at purchase time), stock decrement, empty cart.
     * If anything throws, everything is rolled back (no order, stock and cart untouched).
     *
     * @param  Closure(float): PaymentResult|null  $pay  null for cash on delivery
     */
    private function placeOrder(User $user, string $method, ?Closure $pay): Order
    {
        return DB::transaction(function () use ($user, $method, $pay) {
            $cart = Cart::where('user_id', $user->id)->lockForUpdate()->first();

            $lines = $this->cartLines($cart, lock: true);
            $total = $this->total($lines);

            $payment = $pay ? $pay($total) : null;

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $method,
                'payment_status' => $payment ? 'paid' : 'unpaid',
                'payment_reference' => $payment?->reference,
                'paid_at' => $payment ? now() : null,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'quantity' => $line['quantity'],
                    'price' => $line['product']->price,
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            $cart->items()->delete();

            return $order;
        });
    }

    /**
     * Cart content with fresh product rows.
     *
     * @return Collection<int, array{product: Product, quantity: int}>
     */
    private function cartLines(?Cart $cart, bool $lock): Collection
    {
        $items = $cart ? $cart->items()->get() : collect();

        if ($items->isEmpty()) {
            throw new CheckoutException('Your cart is empty.');
        }

        return $items->map(function ($item) use ($lock) {
            $query = Product::query();

            if ($lock) {
                $query->lockForUpdate();
            }

            $product = $query->find($item->product_id);

            if (! $product || $product->stock < $item->quantity) {
                $name = $product?->name ?? 'a product';

                throw new CheckoutException("Not enough stock for \"{$name}\". Please update your cart.");
            }

            return ['product' => $product, 'quantity' => (int) $item->quantity];
        });
    }

    private function total(Collection $lines): float
    {
        return round($lines->sum(fn ($line) => $line['product']->price * $line['quantity']), 2);
    }

    private function orderPlaced(Order $order)
    {
        $message = $order->isPaid()
            ? 'Payment received. Your order has been placed.'
            : 'Your order has been placed. You will pay in cash on delivery.';

        return redirect()->route('orders.show', $order)->with('success', $message);
    }
}
