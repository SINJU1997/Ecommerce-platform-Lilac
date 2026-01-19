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

        <form method="post" action="{{ route('product.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <input type="text" class="form-control form-control-lg" name="name" placeholder="Product Name" required>
            </div>

            <div class="mb-3">
                <textarea class="form-control form-control-lg" name="description" placeholder="Product Description"></textarea>
            </div>

            <div class="mb-3">
                <input type="number" step="0.01" class="form-control form-control-lg" name="price" placeholder="Product Price" required>
            </div>

            <div class="mb-3">
                <input type="number" class="form-control form-control-lg" name="stock_quantity" placeholder="Stock Quantity" required>
            </div>

            <!-- IMAGE UPLOAD -->
            <div class="mb-3">
                <input type="file" class="form-control form-control-lg" name="image" id="imageUpload" accept="image/*" required>
            </div>

            <!-- IMAGE PREVIEW BOX -->
            <div class="mb-3 text-center">
                <img id="imagePreview" src="" alt="" style="max-width: 200px; display: none; border-radius: 10px;" />
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark btn-lg rounded-1">Save Product</button>
            </div>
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