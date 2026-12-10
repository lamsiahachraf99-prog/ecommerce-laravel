<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Order::with('user')->withCount('items')->latest()->get();

        // Revenue = money really received: paid orders that were not cancelled.
        $revenue = Order::where('payment_status', 'paid')->where('status', '!=', 'cancelled')->sum('total');

        // Cash on delivery orders are 'unpaid' until the admin marks them as delivered.
        $codToCollect = Order::where('payment_method', 'cod')
            ->where('payment_status', 'unpaid')
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        return view('admin.dashboard', compact('orders', 'revenue', 'codToCollect'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $newStatus = $validated['status'];

        $result = DB::transaction(function () use ($order, $newStatus) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->status === 'cancelled') {
                return ['error' => 'A cancelled order cannot be changed.'];
            }

            $changes = ['status' => $newStatus];

            if ($newStatus === 'cancelled') {
                // Give the stock back (once: cancelled orders cannot change again).
                foreach ($order->items as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            // Cash on delivery: the money is collected when the order is delivered.
            if ($newStatus === 'delivered' && $order->payment_method === 'cod' && $order->payment_status === 'unpaid') {
                $changes['payment_status'] = 'paid';
                $changes['paid_at'] = now();
            }

            $order->update($changes);

            return ['order' => $order];
        });

        if (isset($result['error'])) {
            return back()->withErrors(['status' => $result['error']]);
        }

        $message = "Order #{$order->id} is now {$newStatus}.";

        if ($newStatus === 'cancelled' && $result['order']->isPaid()) {
            $message .= ' It was already paid: refund the customer from the payment provider.';
        }

        return back()->with('success', $message);
    }
}
