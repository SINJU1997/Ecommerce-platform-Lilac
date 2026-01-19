@extends('layout')
@section('content')

<div class="container py-5">

    <h2 class="display-4 mb-4">All Products</h2>

    <div class="row">

        <!-- 🔸 LEFT FILTER COLUMN -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('all.products') }}">
                @csrf
                <div class="card p-3">
                    <h6 class="fw-bold mb-3">Price</h6>

                    <input type="range"
                        class="form-range"
                        min="0"
                        max="16500"
                        step="100"
                        id="priceRange"
                        name="max_price"
                        value="{{ request('max_price', 16500) }}"
                        oninput="updatePrice(this.value)">

                    <div class="d-flex justify-content-between mt-2">
                        <span>₹ 0</span>
                        <span>₹ <span id="priceValue">{{ request('max_price', 16500) }}</span></span>
                    </div>

                    <!-- Availability -->
                    <div class="mt-3">
                        <select name="availability" class="form-select">
                            <option value="">All Products</option>
                            <option value="in_stock" {{ request('availability') == 'in_stock' ? 'selected' : '' }}>
                                In Stock
                            </option>
                            <option value="out_of_stock" {{ request('availability') == 'out_of_stock' ? 'selected' : '' }}>
                                Out of Stock
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark mt-3 w-100">
                        Apply Filter
                    </button>
                </div>

            </form>
        </div>

        <!-- 🔸 RIGHT PRODUCTS COLUMN -->
        <div class="col-md-9">
            <div class="row g-4">

                @foreach($products as $product)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100">

                        <img src="{{ asset('product_images/' . $product->image) }}"
                            class="card-img-top"
                            style="height: 250px; object-fit: cover;"
                            alt="{{ $product->name }}">

                        <div class="card-body">
                            <h5>{{ $product->name }}</h5>

                            <p class="text-primary fw-bold">
                                ₹{{ number_format($product->price, 2) }}
                            </p>

                            <p class="text-muted mb-2">
                                Stock: {{ $product->stock_quantity }}
                            </p>

                            @if($product->stock_quantity > 0)
                            <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100">
                                    Add to Cart
                                </button>
                            </form>
                            @else
                            <button class="btn btn-secondary w-100" disabled>
                                Out of Stock
                            </button>
                            @endif

                        </div>

                    </div>
                </div>
                @endforeach

            </div>

            <!-- Pagination -->
            <div class="mt-4 text-center">
                {{ $products->links() }}
            </div>
        </div>

    </div>
</div>

<script>
    function updatePrice(value) {
        document.getElementById('priceValue').innerText = value;
    }
</script>

@endsection