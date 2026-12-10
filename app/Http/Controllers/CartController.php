<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $cart->items()->with('product')->get();

        return view('cart.index', compact('items'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = ($item?->quantity ?? 0) + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'quantity' => "Only {$product->stock} of \"{$product->name}\" in stock.",
            ]);
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create($validated);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $item)
    {
        Gate::authorize('update', $item);

        $request->validate(['quantity' => 'required|integer|min:1']);

        $stock = $item->product->stock;

        if ($request->quantity > $stock) {
            return back()->withErrors([
                'quantity' => "Only {$stock} of \"{$item->product->name}\" in stock.",
            ]);
        }

        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Quantity updated.');
    }

    public function remove(CartItem $item)
    {
        Gate::authorize('delete', $item);

        $item->delete();

        return back()->with('success', 'Item removed.');
    }

    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $cart?->items()->delete();

        return back()->with('success', 'Cart cleared.');
    }
}
