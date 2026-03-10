@extends('layouts.admin')

@section('admin-title', 'Edit Admin - ' . $admin->user->name)

@section('admin-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-edit mr-3 text-primary-600"></i>
                        Edit Administrator
                    </h1>
                    <p class="text-gray-600 mt-1">Update admin role for {{ $admin->user->name }}</p>
                </div>
                <a href="{{ route('admin.admins.index') }}"
                    class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Admins
                </a>
            </div>
        </div>

        <!-- Admin Info -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center space-x-4 mb-6 p-4 bg-gray-50 rounded-xl">
                <img src="{{ $admin->user->profile_photo_url }}" alt="{{ $admin->user->name }}"
                    class="h-16 w-16 rounded-full border-2 border-primary-200">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $admin->user->name }}</h3>
                    <p class="text-gray-600">{{ '@' . $admin->user->username }}</p>
                    <p class="text-sm text-gray-500">{{ $admin->user->email }}</p>
                    <div class="flex items-center space-x-2 mt-1">
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $admin->role === 'super_admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            <i class="fas {{ $admin->role === 'super_admin' ? 'fa-crown' : 'fa-user-shield' }} mr-1"></i>
                            {{ $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                        </span>
                        <span class="text-xs text-gray-500">
                            Added {{ $admin->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <form action="{{ route('admin.admins.update', $admin) }}" method="POST" id="editAdminForm">
                @csrf
                @method('PUT')

                <!-- Simple Role Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-4">
                        Admin Role *
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Super Admin Card -->
                        <label class="relative cursor-pointer {{ $admin->user_id === auth()->id() ? 'opacity-60' : '' }}">
                            <input type="radio" name="role" value="super_admin"
                                {{ old('role', $admin->role) == 'super_admin' ? 'checked' : '' }}
                                class="absolute opacity-0 w-0 h-0"
                                {{ $admin->user_id === auth()->id() ? 'disabled' : '' }}>
                            <div
                                class="border-2 rounded-xl p-5 transition-all duration-200 
                                {{ old('role', $admin->role) == 'super_admin' ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}
                                {{ $admin->user_id === auth()->id() ? 'cursor-not-allowed' : 'hover:border-primary-400 hover:bg-primary-50' }}">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-crown text-purple-600 text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-semibold text-gray-900">Super Administrator</h3>
                                        <p class="text-xs text-gray-600 mt-1">Full access to all features</p>
                                        <ul class="text-xs text-gray-500 mt-2 space-y-1">
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                Manage all users
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                Manage all posts & comments
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                System settings access
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                Manage other admins
                                            </li>
                                        </ul>
                                        @if ($admin->user_id === auth()->id())
                                            <p class="text-xs text-yellow-600 mt-2">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                You cannot change your own role
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Regular Admin Card -->
                        <label class="relative cursor-pointer {{ $admin->user_id === auth()->id() ? 'opacity-60' : '' }}">
                            <input type="radio" name="role" value="admin"
                                {{ old('role', $admin->role) == 'admin' ? 'checked' : '' }}
                                class="absolute opacity-0 w-0 h-0"
                                {{ $admin->user_id === auth()->id() ? 'disabled' : '' }}>
                            <div
                                class="border-2 rounded-xl p-5 transition-all duration-200 
                                {{ old('role', $admin->role) == 'admin' ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}
                                {{ $admin->user_id === auth()->id() ? 'cursor-not-allowed' : 'hover:border-primary-400 hover:bg-primary-50' }}">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-user-shield text-blue-600 text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-semibold text-gray-900">Administrator</h3>
                                        <p class="text-xs text-gray-600 mt-1">Limited administrative access</p>
                                        <ul class="text-xs text-gray-500 mt-2 space-y-1">
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                View users & posts
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2 text-xs"></i>
                                                Manage posts & comments
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-times text-gray-400 mr-2 text-xs"></i>
                                                No system settings
                                            </li>
                                            <li class="flex items-center">
                                                <i class="fas fa-times text-gray-400 mr-2 text-xs"></i>
                                                Cannot manage admins
                                            </li>
                                        </ul>
                                        @if ($admin->user_id === auth()->id())
                                            <p class="text-xs text-gray-500 mt-2">
                                                <i class="fas fa-lock mr-1"></i>
                                                Disabled for your own account
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    @if ($admin->user_id === auth()->id())
                        <p class="text-xs text-yellow-600 mt-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            You cannot change your own admin role
                        </p>
                    @endif

                    @error('role')
                        <span class="text-xs text-red-600 mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Role Description -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-blue-900">Role Information</h4>
                            <p class="text-xs text-blue-700 mt-1">
                                <strong>Super Administrators</strong> have full system access including user management,
                                content moderation, system settings, and admin management.
                                <strong>Administrators</strong> can manage posts and comments but cannot access system
                                settings
                                or manage other administrators.
                            </p>
                            @if ($admin->user_id === auth()->id())
                                <p class="text-xs text-yellow-700 mt-2 font-medium">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Security Note: You cannot modify your own admin role for security reasons.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <!-- Cancel Button -->
                    <a href="{{ route('admin.admins.index') }}"
                        class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>

                    <!-- Update Button -->
                    <button type="submit"
                        class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md flex items-center"
                        {{ $admin->user_id === auth()->id() ? 'disabled' : '' }}>
                        <i class="fas fa-save mr-2"></i>
                        Update Administrator
                    </button>
                </div>
            </form>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <div class="flex items-center text-red-700 mb-2">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <strong>Please fix the following errors:</strong>
                </div>
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleCards = document.querySelectorAll('label.relative:not(.opacity-60)');
            const form = document.getElementById('editAdminForm');
            const submitButton = form.querySelector('button[type="submit"]');

            // Cek apakah user sedang mengedit dirinya sendiri
            const isOwnAccount = @json($admin->user_id === auth()->id());

            // Card selection styling - HANYA untuk yang bisa diklik
            roleCards.forEach(card => {
                const radio = card.querySelector('input[type="radio"]');

                // Hanya tambahkan event listener jika bukan akun sendiri
                if (!isOwnAccount) {
                    card.addEventListener('click', function() {
                        // Reset semua style
                        roleCards.forEach(c => {
                            const cardDiv = c.querySelector('div');
                            cardDiv.classList.remove('border-primary-500', 'bg-primary-50');
                            cardDiv.classList.add('border-gray-200');
                        });

                        // Tambahkan style ke yang dipilih
                        const selectedDiv = this.querySelector('div');
                        selectedDiv.classList.add('border-primary-500', 'bg-primary-50');
                        selectedDiv.classList.remove('border-gray-200');
                    });
                }

                // Inisialisasi style untuk yang udah checked
                if (radio.checked) {
                    const cardDiv = card.querySelector('div');
                    cardDiv.classList.add('border-primary-500', 'bg-primary-50');
                    cardDiv.classList.remove('border-gray-200');
                }
            });

            // Validasi form sebelum submit
            form.addEventListener('submit', function(e) {
                const role = document.querySelector('input[name="role"]:checked')?.value;

                if (!role) {
                    e.preventDefault();
                    alert('Please select a role.');
                    return false;
                }

                if (isOwnAccount) {
                    e.preventDefault();
                    alert('You cannot modify your own admin role.');
                    return false;
                }
            });

            // Nonaktifkan semua input jika edit akun sendiri
            if (isOwnAccount) {
                const formInputs = form.querySelectorAll('input, select, textarea');
                formInputs.forEach(input => {
                    if (input.type !== 'hidden') {
                        input.disabled = true;
                    }
                });

                if (submitButton) {
                    submitButton.innerHTML = '<i class="fas fa-lock mr-2"></i> Modification Disabled';
                    submitButton.classList.remove('hover:-translate-y-0.5', 'hover:bg-primary-700');
                    submitButton.classList.add('bg-gray-400', 'cursor-not-allowed');
                    submitButton.disabled = true;
                }
            }
        });
    </script>

    <style>
        label.relative:not(.opacity-60):hover div:not(.cursor-not-allowed) {
            border-color: #0ea5e9;
            background-color: #f0f9ff;
        }

        input[type="radio"]:checked+div {
            border-color: #0ea5e9;
            background-color: #f0f9ff;
        }

        .cursor-not-allowed {
            cursor: not-allowed !important;
        }
    </style>
@endpush
