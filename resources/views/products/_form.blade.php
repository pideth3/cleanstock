@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<label for="name">Product name</label>
<input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>

<label for="category_id">Category</label>
<select id="category_id" name="category_id">
    <option value="">Select category</option>
    @foreach ($categories ?? [] as $category)
        <option value="{{ data_get($category, 'id') }}" @selected(old('category_id', data_get($product ?? null, 'category_id', '')) == data_get($category, 'id'))>
            {{ data_get($category, 'name', '') }}
        </option>
    @endforeach
</select>

<label for="price">Price</label>
<input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price ?? '') }}">