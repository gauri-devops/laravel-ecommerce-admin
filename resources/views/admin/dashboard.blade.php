@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-500">Total Sales</h2>
        <p class="text-2xl font-bold">${{ $totalSales }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-500">Total Orders</h2>
        <p class="text-2xl font-bold">{{ $totalOrders }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-500">Products</h2>
        <p class="text-2xl font-bold">{{ $totalProducts }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-gray-500">Customers</h2>
        <p class="text-2xl font-bold">{{ $totalCustomers }}</p>
    </div>

</div>

@endsection