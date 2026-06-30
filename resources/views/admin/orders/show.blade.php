@extends('admin.layout')

@section('content')
<div class="order-detail-container">
    <div class="page-header">
        <h1>Order #{{ $order->id }}</h1>
        <span class="order-date">{{ $order->created_at->format('M d, Y H:i') }}</span>
    </div>

    <div class="order-grid">
        <div class="card customer-info">
            <h2>Customer Information</h2>
            <div class="info-row">
                <span class="label">Name:</span>
                <span class="value">{{ $order->customer_name }}</span>
            </div>
            <div class="info-row">
                <span class="label">Phone:</span>
                <span class="value">{{ $order->phone }}</span>
            </div>
            <div class="info-row">
                <span class="label">Address:</span>
                <span class="value">{{ $order->address }}</span>
            </div>
        </div>

        <div class="card order-status">
            <h2>Order Status</h2>
            <form method="post" action="{{ route('admin.orders.update',$order) }}">
                @csrf
                @method('patch')
                <div class="form-group">
                    <label for="status">Current Status</label>
                    <select name="status" id="status" class="status-select">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn-update">Update Status</button>
            </form>
        </div>

        <div class="card order-summary">
            <h2>Order Summary</h2>
            <div class="summary-row total">
                <span>Total Amount:</span>
                <span class="total-amount">${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="card order-items">
        <h2>Order Items</h2>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td class="product-name">{{ $item->product_name }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="subtotal">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="action-buttons">
        <a href="{{ route('admin.orders.index') }}" class="btn-back">Back to Orders</a>
    </div>
</div>
@endsection