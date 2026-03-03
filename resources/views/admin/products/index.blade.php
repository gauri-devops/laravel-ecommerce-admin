@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold">Products</h1>
    <a href="{{ route('admin.products.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Add Product
    </a>
</div>

<div class="bg-white shadow rounded">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Image</th>
                <th class="p-3">Name</th>
                <th class="p-3">Price</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr class="border-b">
                <td class="p-3">
                    @if($product->image)
                        <img width="50" src="{{ asset('storage/'.$product->image) }}"
                             class="w-12 h-12 object-cover">
                    @endif
                </td>
                <td class="p-3">{{ $product->name }}</td>
                <td class="p-3">${{ $product->price }}</td>
                <td class="p-3">
                    @if($product->stock < 5)
                        <span class="text-red-600 font-bold">
                            Low ({{ $product->stock }})
                        </span>
                    @else
                        {{ $product->stock }}
                    @endif
                </td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('admin.products.edit',$product) }}"
                       class="text-blue-600">Edit</a>

                    <form method="POST"
                          action="{{ route('admin.products.destroy',$product) }}"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@endsection