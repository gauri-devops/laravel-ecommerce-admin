@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold">Categories</h1>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Add Category
    </a>
</div>

<div class="bg-white shadow rounded">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Name</th>
                <th class="p-3">Status</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr class="border-b">
                <td class="p-3">{{ $category->name }}</td>
                <td class="p-3">
                    {{ $category->status ? 'Active' : 'Inactive' }}
                </td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('admin.categories.edit',$category) }}"
                       class="text-blue-600">Edit</a>

                    <form method="POST"
                          action="{{ route('admin.categories.destroy',$category) }}"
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