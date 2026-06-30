@extends('admin.layout')

@section('content')
<div class="page-header">
    <h1>Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-create">Create Product</a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td class="image-cell">
                    @if($product->image_url)
                        <img class="product-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    @else
                        <div class="no-image">No Image</div>
                    @endif
                </td>
                <td class="name-cell">{{ $product->name }}</td>
                <td>{{ $product->category?->name ?? 'N/A' }}</td>
                <td class="price-cell">${{ number_format($product->price, 2) }}</td>
                <td>
                    {{ $product->stock }}
                </td>
                <td class="actions-cell" >
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">Edit</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this product?')">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($products->hasPages())
<div class="pagination-container">
    {{ $products->links() }}
</div>
@endif
@endsection