@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<h1>Add a product</h1>

<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <label>Name</label><br>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name') <small style="color:red">{{ $message }}</small> @enderror
    <br><br>

    <label>Description</label><br>
    <textarea name="description">{{ old('description') }}</textarea>
    @error('description') <small style="color:red">{{ $message }}</small> @enderror
    <br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" value="{{ old('price') }}">
    @error('price') <small style="color:red">{{ $message }}</small> @enderror
    <br><br>

    <label>Category</label><br>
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
    <br><br>

    <button type="submit">Save</button>
</form>