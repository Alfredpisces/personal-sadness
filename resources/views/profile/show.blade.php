@extends('layouts.app')

@section('title', 'My Profile - CaféEase')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="dashboard-header" style="border-left: 8px solid #FF9800;">
        <h1><i class="fas fa-user-circle me-2"></i>My Profile</h1>
        <p class="mb-0">Update your account credentials</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="dashboard-card manager">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fas fa-exclamation-circle me-2"></i>Validation Error</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-6">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-6">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <!-- Change Password Section -->
                    <h5 class="mb-3"><i class="fas fa-lock me-2"></i>Change Password</h5>

                    <!-- Current Password -->
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-6">Current Password</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               id="current_password" name="current_password" required>
                        @error('current_password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-6">New Password <small class="text-muted">(Leave blank to keep current)</small></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password">
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-6">Confirm New Password</label>
                        <input type="password" class="form-control" id="password_confirmation" 
                               name="password_confirmation">
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-cafeease">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-cafeease">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <h5 class="card-title"><i class="fas fa-info-circle me-2"></i>Account Information</h5>
                <div class="mb-3">
                    <small class="text-muted">Name</small>
                    <p class="fw-6">{{ auth()->user()->name }}</p>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Email</small>
                    <p class="fw-6">{{ auth()->user()->email }}</p>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Role</small>
                    <p class="fw-6">
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-danger">Admin</span>
                        @else
                            <span class="badge bg-warning">Manager</span>
                        @endif
                    </p>
                </div>
                <div class="mb-0">
                    <small class="text-muted">Member Since</small>
                    <p class="fw-6">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection