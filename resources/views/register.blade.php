@extends('layout')
@section('content')
<section id="register" style="background: url('images/background-img.png') no-repeat;">
    <div class="container">
        <div class="row my-5 py-5">
            <div class="offset-md-3 col-md-6 my-5">
                <h2 class="display-3 fw-normal text-center">Registration</h2>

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


                <form method="post" action="/registered">
                    @csrf
                    <div class="mb-3">
                        <input type="text" class="form-control form-control-lg" name="name" placeholder="Enter Your Name">
                    </div>

                    <div class="mb-3">
                        <input type="email" class="form-control form-control-lg" name="email" placeholder="Enter Your Email Address">
                    </div>

                    <div class="mb-3">
                        <input type="password" class="form-control form-control-lg" name="password" placeholder="Create Password">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg rounded-1">Register it now</button>
                        <div class="text-center">Already have an account? <a href="/login">Login</a></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection