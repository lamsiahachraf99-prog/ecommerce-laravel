@extends('layouts.app')
@section('title', 'Edit product')

@section('content')
<h3 class="mb-3">Edit product</h3>
<form method="POST" action="{{ route('products.update', $product) }}" style="max-width:600px">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
        @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
</form>
@endsection
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" class="form-control" required>
        @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
