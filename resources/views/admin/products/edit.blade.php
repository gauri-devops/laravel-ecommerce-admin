@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Product</h1>

<form method="POST"
      action="{{ route('admin.products.update', $product) }}"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow space-y-4 max-w-2xl">

    @csrf
    @method('PUT')

    <!-- Category -->
    <div>
        <label class="block mb-1 font-medium">Category</label>
        <select name="category_id" class="w-full border p-2 rounded">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Name -->
    <div>
        <label class="block mb-1 font-medium">Product Name</label>
        <input type="text"
               name="name"
               value="{{ old('name', $product->name) }}"
               class="w-full border p-2 rounded">
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block mb-1 font-medium">Price</label>
        <input type="number"
               step="0.01"
               name="price"
               value="{{ old('price', $product->price) }}"
               class="w-full border p-2 rounded">
        @error('price')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Discount Price -->
    <div>
        <label class="block mb-1 font-medium">Discount Price</label>
        <input type="number"
               step="0.01"
               name="discount_price"
               value="{{ old('discount_price', $product->discount_price) }}"
               class="w-full border p-2 rounded">
    </div>

    <!-- Stock -->
    <div>
        <label class="block mb-1 font-medium">Stock</label>
        <input type="number"
               name="stock"
               value="{{ old('stock', $product->stock) }}"
               class="w-full border p-2 rounded">
        @error('stock')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Current Image -->
    @if($product->image)
        <div>
            <label class="block mb-1 font-medium">Current Image</label>
            <img src="{{ asset('storage/'.$product->image) }}"
                 class="w-32 h-32 object-cover rounded shadow">
        </div>
    @endif

    <!-- Upload New Image -->
    <div>
        <label class="block mb-1 font-medium">Change Image</label>
        <input type="file"
               name="image"
               class="w-full border p-2 rounded">
    </div>

    <!-- Description -->
    <div>
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="description"
                  class="w-full border p-2 rounded"
                  rows="4">{{ old('description', $product->description) }}</textarea>
    </div>

    <!-- Status -->
    <div class="flex items-center space-x-2">
        <input type="checkbox"
               name="status"
               value="1"
               {{ $product->status ? 'checked' : '' }}>
        <label>Active</label>
    </div>

    <!-- Buttons -->
    <div class="flex space-x-3 pt-4">
        <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Update Product
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Cancel
        </a>
    </div>

</form>

@endsection