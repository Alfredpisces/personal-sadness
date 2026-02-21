@extends('layouts.manager-layout')

@section('title', 'Add Staff Member - CaféEase Manager')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-cafeease-900 flex items-center gap-3">
            <i class="fas fa-user-plus text-cafeease-600"></i>
            Add Staff Member
        </h1>
    </div>

    <!-- Form Card -->
    <div class="card-cafeease max-w-2xl">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-error mb-6">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <h3 class="font-bold">Please fix the following errors:</h3>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('manager.staff.store') }}" method="POST" class="form-control space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Full Name *</span>
                        </label>
                        <input type="text" name="name" placeholder="e.g., John Doe"
                            class="input input-bordered @error('name') input-error @enderror" value="{{ old('name') }}"
                            required>
                        @error('name')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Email *</span>
                        </label>
                        <input type="email" name="email" placeholder="e.g., john@cafe.com"
                            class="input input-bordered @error('email') input-error @enderror" value="{{ old('email') }}"
                            required>
                        @error('email')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Password *</span>
                        </label>
                        <input type="password" name="password" placeholder="Minimum 8 characters"
                            class="input input-bordered @error('password') input-error @enderror" required minlength="8">
                        @error('password')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Confirm Password *</span>
                        </label>
                        <input type="password" name="password_confirmation" placeholder="Confirm password"
                            class="input input-bordered @error('password_confirmation') input-error @enderror" required
                            minlength="8">
                        @error('password_confirmation')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Role *</span>
                        </label>
                        <select name="role" class="select select-bordered @error('role') select-error @enderror"
                            required>
                            <option value="">Select Role</option>
                            <option value="barista" {{ old('role') === 'barista' ? 'selected' : '' }}>Barista</option>
                            <option value="cashier" {{ old('role') === 'cashier' ? 'selected' : '' }}>Cashier</option>
                        </select>
                        @error('role')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Phone Number (Optional)</span>
                        </label>
                        <input type="tel" name="phone" placeholder="e.g., +63 9123456789"
                            class="input input-bordered @error('phone') input-error @enderror" value="{{ old('phone') }}">
                        @error('phone')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span>You are adding a new Barista or Cashier. Manager accounts are managed separately.</span>
                </div>

                <div class="flex gap-2 mt-6">
                    <a href="{{ route('manager.staff.index') }}" class="btn btn-ghost">
                        <i class="fas fa-arrow-left"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-cafeease gap-2">
                        <i class="fas fa-save"></i>
                        Add Staff Member
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
