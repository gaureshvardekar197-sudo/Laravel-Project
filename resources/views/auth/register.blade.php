@extends('layouts.app')

<title>Register</title>

@section('content')

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h3 class="text-center mb-3">Create Account</h3>
                    <p class="text-center text-muted mb-4">Sign up to get started</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="Enter your name">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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
                                   placeholder="Create password">

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password"
                                   class="form-control"
                                   name="password_confirmation"
                                   required
                                   placeholder="Confirm password">
                        </div>

                        <!-- Register Button -->
                        <button class="btn btn-primary w-100 mb-3">Register</button>

                        <!-- Login Link -->
                        <p class="text-center mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}">Login</a>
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
