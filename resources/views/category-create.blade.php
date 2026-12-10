<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name') <small style="color:red">{{ $message }}</small> @enderror

    <label>Description</label>
    <textarea name="description">{{ old('description') }}</textarea>
    @error('description') <small style="color:red">{{ $message }}</small> @enderror

    <label>Price</label>
    <input type="number" step="0.01" name="price" value="{{ old('price') }}">
    @error('price') <small style="color:red">{{ $message }}</small> @enderror

    <label>Category</label>
    <select name="category_id">
        <option value="">-- Choose --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <small style="color:red">{{ $message }}</small> @enderror

    <button type="submit">Save</button>
</form>