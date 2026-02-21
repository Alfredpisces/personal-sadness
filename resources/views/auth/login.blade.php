@extends('layouts.app')

@section('title', 'Login - CaféEase')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo.svg') }}" alt="CaféEase Logo" style="max-width: 150px;">
                <h2 class="cafeease-brand mt-3">CaféEase</h2>
                <p class="text-muted">Admin & Staff Portal</p>
            </div>

            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </h4>

                    <!-- Session Status -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-circle me-2"></i>Login Failed</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-6">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: var(--cafeease-light); border: 2px solid #e0e0e0;">
                                    <i class="fas fa-envelope text-cafeease"></i>
                                </span>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="Enter your email"
                                       required 
                                       autofocus>
                                @error('email')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-6">Password</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: var(--cafeease-light); border: 2px solid #e0e0e0;">
                                    <i class="fas fa-lock text-cafeease"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Enter your password"
                                       required>
                                @error('password')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="btn btn-cafeease w-100 py-2 fw-6">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center text-muted small mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Need an account? Contact your administrator
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4">
                <p class="text-muted small">© 2026 CaféEase - Coffee Management System</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .input-group-text {
        border: 2px solid #e0e0e0 !important;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--cafeease-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(196, 165, 123, 0.25) !important;
    }

    .fw-6 {
        font-weight: 600;
    }

    .card {
        border-radius: 12px !important;
    }

    body {
        background-color: #f5f1ed;
    }
</style>
@endpush
@endsection