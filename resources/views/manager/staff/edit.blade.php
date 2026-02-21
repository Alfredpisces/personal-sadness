@extends('layouts.manager-layout')

@section('title', 'Edit Staff Member - CaféEase Manager')

@section('content')
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-cafeease-900 flex items-center gap-3">
                <i class="fas fa-user-edit text-cafeease-600"></i>
                Edit Staff Member
            </h1>
            <p class="text-gray-600 mt-2">{{ $user->name }}</p>
        </div>
        <a href="{{ route('manager.staff.index') }}" class="btn btn-ghost gap-2">
            <i class="fas fa-arrow-left"></i>
            Back to Staff
        </a>
    </div>

    <!-- Status Alert -->
    @if ($user->status === 'inactive')
        <div class="alert alert-warning mb-6">
            <i class="fas fa-exclamation-circle"></i>
            <span><strong>Deactivated:</strong> This staff member cannot log in or make sales.</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Edit Form -->
        <div class="lg:col-span-2">
            <div class="card-cafeease">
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

                    @if (session('success'))
                        <div class="alert alert-success mb-6">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('manager.staff.update', $user->id) }}" method="POST"
                        class="form-control space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text font-semibold">Full Name *</span>
                                </label>
                                <input type="text" name="name" placeholder="e.g., John Doe"
                                    class="input input-bordered @error('name') input-error @enderror"
                                    value="{{ old('name', $user->name) }}" required>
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
                                    class="input input-bordered @error('email') input-error @enderror"
                                    value="{{ old('email', $user->email) }}" required>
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
                                    <span class="label-text font-semibold">Role *</span>
                                </label>
                                <select name="role" class="select select-bordered @error('role') select-error @enderror"
                                    required>
                                    <option value="">Select Role</option>
                                    <option value="barista" {{ old('role', $user->role) === 'barista' ? 'selected' : '' }}>
                                        Barista</option>
                                    <option value="cashier" {{ old('role', $user->role) === 'cashier' ? 'selected' : '' }}>
                                        Cashier</option>
                                    <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>
                                        Manager</option>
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
                                    class="input input-bordered @error('phone') input-error @enderror"
                                    value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <label class="label">
                                        <span class="label-text-alt text-error">{{ $message }}</span>
                                    </label>
                                @enderror
                            </div>
                        </div>

                        <div class="divider my-4"></div>

                        <h3 class="text-lg font-semibold text-cafeease-900">Change Password</h3>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <span>Leave blank to keep the current password</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text font-semibold">New Password</span>
                                </label>
                                <input type="password" name="password" placeholder="Minimum 8 characters"
                                    class="input input-bordered @error('password') input-error @enderror" minlength="8">
                                @error('password')
                                    <label class="label">
                                        <span class="label-text-alt text-error">{{ $message }}</span>
                                    </label>
                                @enderror
                            </div>

                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text font-semibold">Confirm Password</span>
                                </label>
                                <input type="password" name="password_confirmation" placeholder="Confirm new password"
                                    class="input input-bordered @error('password_confirmation') input-error @enderror"
                                    minlength="8">
                                @error('password_confirmation')
                                    <label class="label">
                                        <span class="label-text-alt text-error">{{ $message }}</span>
                                    </label>
                                @enderror
                            </div>
                        </div>

                        <div class="flex gap-2 mt-8">
                            <a href="{{ route('manager.staff.index') }}" class="btn btn-ghost">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-cafeease gap-2">
                                <i class="fas fa-save"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Staff Info Card -->
            <div class="card-cafeease">
                <div class="card-body">
                    <h3 class="card-title text-cafeease-600 text-lg mb-4">
                        <i class="fas fa-user"></i>
                        Staff Information
                    </h3>

                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Email</p>
                            <p class="text-sm font-semibold">{{ $user->email }}</p>
                        </div>
                        <div class="divider my-2"></div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Role</p>
                            <p class="text-sm font-semibold capitalize">{{ $user->role }}</p>
                        </div>
                        <div class="divider my-2"></div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Status</p>
                            <p class="text-sm font-semibold">
                                @if ($user->status === 'active')
                                    <span class="badge badge-success gap-2">Active</span>
                                @else
                                    <span class="badge badge-ghost gap-2">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card-cafeease border-l-4 border-error">
                <div class="card-body">
                    <h3 class="card-title text-error text-lg mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                        Actions
                    </h3>

                    <div class="space-y-2">
                        @if ($user->status === 'active')
                            <button class="btn btn-sm btn-block btn-warning gap-2"
                                onclick="document.getElementById('deactivateModal').showModal()">
                                <i class="fas fa-ban"></i>
                                Deactivate Account
                            </button>
                        @else
                            <form action="{{ route('manager.staff.reactivate', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-block btn-info gap-2">
                                    <i class="fas fa-check"></i>
                                    Reactivate Account
                                </button>
                            </form>
                        @endif

                        <button class="btn btn-sm btn-block btn-error gap-2"
                            onclick="document.getElementById('deleteModal').showModal()">
                            <i class="fas fa-trash"></i>
                            Delete Permanently
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deactivate Modal -->
    <dialog id="deactivateModal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg flex items-center gap-2 text-warning mb-4">
                <i class="fas fa-ban"></i>
                Deactivate Staff Member
            </h3>

            <p class="mb-4">Are you sure you want to deactivate <strong>{{ $user->name }}</strong>?</p>

            <ul class="list-disc list-inside text-sm text-gray-600 mb-4 space-y-1">
                <li>They cannot log in</li>
                <li>They cannot make sales</li>
                <li>Data will be preserved</li>
            </ul>

            <div class="modal-action">
                <button class="btn" onclick="document.getElementById('deactivateModal').close()">Cancel</button>
                <form action="{{ route('manager.staff.deactivate', $user->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning">Deactivate</button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Delete Modal -->
    <dialog id="deleteModal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg flex items-center gap-2 text-error mb-4">
                <i class="fas fa-exclamation-triangle"></i>
                Delete Staff Member
            </h3>

            <p class="mb-4">Are you sure you want to permanently delete <strong>{{ $user->name }}</strong>?</p>

            <p class="text-sm text-error font-bold mb-4">⚠️ This action cannot be undone!</p>

            <ul class="list-disc list-inside text-sm text-error mb-4 space-y-1">
                <li>All data will be deleted</li>
                <li>Sales records will be removed</li>
                <li>Cannot be recovered</li>
            </ul>

            <div class="modal-action">
                <button class="btn" onclick="document.getElementById('deleteModal').close()">Cancel</button>
                <form action="{{ route('manager.staff.destroy', $user->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-error">Delete Permanently</button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>
@endsection
