<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waggy - Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid d-flex justify-content-between align-items-center pt-3">
        <h1>
            <a href="/admin/dashboard" class="text-decoration-none">Welcome {{ Auth::user()->name }}</a>
        </h1>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.orders') }}" class="btn btn-dark mt-3">View All Orders</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger mt-3" type="submit">Logout</button>
            </form>
        </div>
    </div>


    <hr>

    <div class="container mt-4">
        <div class="d-flex justify-content-between mx-5 pt-3">
            <h2 class="mb-3">All Products</h2>
            <a href="/admin/add-product" class="btn btn-primary mt-3 mb-3">Add +</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Description</th>
                    <th>Price (₹)</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="">
                        @if($product->image)
                        <img src="{{ asset('product_images/' . $product->image) }}"
                            width="40" height="40"
                            style="object-fit: cover; border-radius: 5px;">

                        @endif
                        <br><span>{{ $product->name }}</span>
                    </td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock_quantity }}</td>
                    <td style="width: 150px;">
                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('product.delete', $product->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this product?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        No product available
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
        <div class="mt-3">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>

    </div>

</body>

</html>