@extends('layout')
@section('content')

<div class="container">
    <h1 class="text-center mt-5 mb-5">Cart Items</h1>

    <!-- Update Cart Form -->
    <form action="{{ route('cart.update') }}" method="POST">
        @csrf
        <ul class="list-group mb-3">
            @php $total = 0; @endphp
            @forelse($cartItems as $item)
                @php $total += $item->price * $item->quantity; @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset('product_images/' . $item->product->image) }}"
                             width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                        <div>
                            <h6 class="my-0">{{ $item->product->name }}</h6>
                            <input type="number"
                                   name="quantities[{{ $item->id }}]"
                                   value="{{ $item->quantity }}"
                                   min="1"
                                   max="{{ $item->product->stock_quantity }}"
                                   class="form-control"
                                   style="width: 80px;">
                        </div>
                    </div>
                    <span class="text-muted">₹{{ $item->price * $item->quantity }}</span>
                </li>
            @empty
                <li class="list-group-item text-center">Your cart is empty</li>
            @endforelse
        </ul>

        <div class="d-flex justify-content-between mb-3">
            <strong>Total:</strong>
            <strong>₹{{ $total }}</strong>
        </div>

        <button type="submit" class="btn btn-primary">Update Cart</button>
    </form>

    <!-- Place Order Form -->
    <form action="{{ route('order.place') }}" method="POST" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-success">Place the Order</button>
    </form>
</div>

@endsection
