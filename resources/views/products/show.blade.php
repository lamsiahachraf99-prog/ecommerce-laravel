@extends('layouts.shop')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-link px-0 mb-3">&larr; Back to products</a>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            @if($product->category)
                <span class="badge text-bg-secondary mb-2">{{ $product->category->name }}</span>
            @endif

            <h1 class="h2">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->description }}</p>
            <p class="fs-4 fw-bold">{{ number_format($product->price, 2) }} MAD</p>

            <p class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
            </p>

            @auth
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width:90px">
                        <button class="btn btn-primary">Add to cart</button>
                    </form>
                @else
                    <button class="btn btn-secondary" disabled>Out of stock</button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Log in to buy</a>
            @endauth

            @can('access-admin')
                <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning mt-3">Edit product</a>
            @endcan
        </div>
    </div>
@endsection