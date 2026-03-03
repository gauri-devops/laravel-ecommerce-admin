@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    Order #{{ $order->order_number }}
</h1>

<div class="bg-white p-6 rounded shadow mb-6">
    <p><strong>Customer:</strong> {{ $order->user->name }}</p>
    <p><strong>Total:</strong> ${{ $order->total_amount }}</p>
    <p><strong>Payment:</strong> {{ ucfirst($order->payment_status) }}</p>
</div>

<div class="bg-white p-6 rounded shadow mb-6">
    <h2 class="font-bold mb-4">Items</h2>

    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-2">Product</th>
                <th class="p-2">Qty</th>
                <th class="p-2">Price</th>
            </tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
            <tr class="border-b">
                <td class="p-2">{{ $item->product->name }}</td>
                <td class="p-2">{{ $item->quantity }}</td>
                <td class="p-2">${{ $item->price }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white p-6 rounded shadow">
    <form method="POST"
          action="{{ route('admin.orders.updateStatus',$order) }}"
          class="flex space-x-3 items-center">
        @csrf

        <select name="order_status"
                class="border p-2 rounded">
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update Status
        </button>
    </form>
</div>

@endsection