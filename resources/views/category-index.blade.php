@extends('layouts.shop')
@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Products</h3>
    @can('create', App\Models\Product::class)
        <a href="{{ route('products.create') }}" class="btn btn-success">New product</a>
    @endcan
</div>

@if($products->isEmpty())
    <p>No products yet.</p>
@else
    <div class="row g-3">
        @foreach($products as $product)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="card-img-top" style="height:180px;object-fit:cover">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $product->category->name ?? 'No category' }}</span>
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text small text-muted">{{ Str::limit($product->description, 60) }}</p>
                        <p class="fw-bold mb-0">{{ number_format($product->price, 2) }} MAD</p>
                        <small class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
                        </small>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">Details</a>
                        @can('update', $product)
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                        @endcan
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endif
@endsection