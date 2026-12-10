@extends('layouts.shop')

@section('title', 'Your cart')

@section('content')
    <h1 class="mb-4">Your cart</h1>

    @if($items->isEmpty())
        <div class="alert alert-info">
            Your cart is empty.
            <a href="{{ route('products.index') }}" class="alert-link">Browse products</a>
        </div>
    @else
        @php
            $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);
        @endphp

        <div class="card shadow-sm mb-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th style="width:200px">Quantity</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('products.show', $item->product) }}" class="text-decoration-none fw-semibold">
                                        {{ $item->product->name }}
                                    </a>
                                </td>
                                <td class="text-end">{{ number_format($item->product->price, 2) }} MAD</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control form-control-sm" style="width:80px">
                                        <button class="btn btn-outline-secondary btn-sm">Update</button>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold">{{ number_format($item->product->price * $item->quantity, 2) }} MAD</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-secondary">Clear cart</button>
            </form>

            <div class="text-end">
                <div class="fs-4 fw-bold mb-2">Total: {{ number_format($total, 2) }} MAD</div>

                @if(Route::has('checkout.create'))
                    <a href="{{ route('checkout.create') }}" class="btn btn-success">Checkout</a>
                @else
                    <button class="btn btn-success" disabled>Checkout (coming next)</button>
                @endif
            </div>
        </div>
    @endif
@endsection
