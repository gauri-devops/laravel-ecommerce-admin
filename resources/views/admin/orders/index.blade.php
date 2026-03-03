@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Orders</h1>

<div class="bg-white shadow rounded overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Order #</th>
                <th class="p-3">Customer</th>
                <th class="p-3">Total</th>
                <th class="p-3">Payment</th>
                <th class="p-3">Status</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr class="border-b">
                <td class="p-3">{{ $order->order_number }}</td>
                <td class="p-3">{{ $order->user->name }}</td>
                <td class="p-3">${{ $order->total_amount }}</td>
                <td class="p-3">{{ ucfirst($order->payment_status) }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-white
                        {{ $order->order_status == 'pending' ? 'bg-yellow-500' : '' }}
                        {{ $order->order_status == 'processing' ? 'bg-blue-500' : '' }}
                        {{ $order->order_status == 'shipped' ? 'bg-purple-500' : '' }}
                        {{ $order->order_status == 'delivered' ? 'bg-green-600' : '' }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </td>
                <td class="p-3">
                    <a href="{{ route('admin.orders.show',$order) }}"
                       class="text-blue-600">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>

@endsection