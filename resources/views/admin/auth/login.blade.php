@extends('layouts.app')

@section('title', 'Admin Login - PetCare')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow p-4">

                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock text-success" style="font-size: 45px;"></i>
                    <h2 class="fw-bold mt-3">Admin Login</h2>
                    <p class="text-muted">Sign in to manage PetCare</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Login
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection