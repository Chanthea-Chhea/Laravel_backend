@extends('admin.layout')

@section('content')
<div class="page-header">
    <h1>Orders</h1>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->phone }}</td>
                <td class="price-cell">${{ number_format($order->total, 2) }}</td>
                <td>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="actions-cell">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-view">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($orders->hasPages())
<div class="pagination-container">
    {{ $orders->links() }}
</div>
@endif
@endsection
