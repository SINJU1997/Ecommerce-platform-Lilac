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

    <div class="container-fluid d-flex justify-content-between  pt-3">
        <h1><a href="/admin/dashboard" class="text-decoration-none">Welcome {{ Auth::user()->name }}</a></h1>
        <a href="/logout" class="btn btn-danger mt-3">Logout</a>
    </div>

    <hr>

    <div class="container mt-4">
        <h2 class="display-3 fw-normal text-center mb-4">Add Product</h2>
        @if (session('success'))
        <div class="alert alert-success" id="successMessage">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const msg = document.getElementById('successMessage');
                if (msg) {
                    msg.style.transition = "opacity 0.5s";
                    msg.style.opacity = "0";

                    setTimeout(() => msg.remove(), 500);
                }
            }, 3000); // 3 seconds
        </script>
        @endif

        <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" value="{{ $product->name }}" class="form-control mb-3">
            <textarea name="description" class="form-control mb-3">{{ $product->description }}</textarea>
            <input type="number" name="price" value="{{ $product->price }}" class="form-control mb-3">
            <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" class="form-control mb-3">

            <p>Current Image:</p>
            <img src="{{ asset('product_images/' . $product->image) }}" width="80">

            <input type="file" name="image" class="form-control mb-3">

            <button class="btn btn-success">Update Product</button>
        </form>

        <!-- JS FOR IMAGE PREVIEW -->
        <script>
            document.getElementById('imageUpload').addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (file) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = URL.createObjectURL(file);
                    preview.style.display = 'block';
                }
            });
        </script>



    </div>

</body>

</html>