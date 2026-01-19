@extends('layout')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">My Orders</h2>

    @forelse($orders as $order)
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span>
                    <strong>Order #{{ $order->order_number }}</strong>
                </span>
                <span>
                    {{ $order->created_at->format('d M Y') }}
                </span>
            </div>

            <div class="card-body">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td width="80">
                                <img src="{{ asset('product_images/' . $item->product->image) }}"
                                     class="img-fluid rounded"
                                     alt="{{ $item->product->name }}">
                            </td>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end">
                    <strong>Total:</strong> ₹{{ $order->total_amount }}
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            You have no orders yet.
        </div>
    @endforelse

</div>
@endsection
