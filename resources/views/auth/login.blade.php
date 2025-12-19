@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h3 class="text-center mb-3">Login</h3>
                    <p class="text-center text-muted mb-4">Sign in to your account</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="Enter your email">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password"
                                   required
                                   placeholder="Enter your password">

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <input type="checkbox" name="remember"> Remember Me
                            </div>

                            <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Password?</a>
                        </div>

                        <!-- Login Button -->
                        <button class="btn btn-primary w-100 mb-3">Login</button>

                        <!-- Register Link -->
                        <p class="text-center mb-0">
                            Don't have an account?
                            <a href="{{ route('register') }}">Register</a>
                        </p>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>


<style>
    body {
        background: #f5f6fa;
    }

    .card {
        border-radius: 10px;
    }

    .btn-primary {
        border-radius: 50px;
    }
</style>

@endsection
