@extends('layout')
@section('content')
<section id="register" style="background: url('images/background-img.png') no-repeat;">
    <div class="container ">
        <div class="row my-5 py-5">
            <div class="offset-md-3 col-md-6 my-5 ">
                <h2 class="display-3 fw-normal text-center"><span class="text-primary">Login</span>
                </h2>
                <form method="post" action="/loggedin">
                    @csrf
                    <div class="mb-3">
                        <input type="email" class="form-control form-control-lg" name="email" id="email"
                            placeholder="Enter Your Email Address">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control form-control-lg" name="password" id="password"
                            placeholder="Create Password">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg rounded-1">Login Now</button>
                        <div class="text-center">You don't have an account? <a href="/register">Register Now</a></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection