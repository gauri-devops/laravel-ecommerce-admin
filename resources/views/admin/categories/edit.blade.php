@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Category</h1>

<form method="POST"
      action="{{ route('admin.categories.update',$category) }}"
      class="bg-white p-6 rounded shadow space-y-4">

    @csrf
    @method('PUT')

    <input type="text" name="name"
           value="{{ $category->name }}"
           class="w-full border p-2 rounded">

    <textarea name="description"
              class="w-full border p-2 rounded">{{ $category->description }}</textarea>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update
    </button>

</form>

@endsection