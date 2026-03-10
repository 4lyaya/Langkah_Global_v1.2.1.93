@extends('layouts.admin')

@section('admin-title', 'Add New Admin')

@section('admin-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-plus mr-3 text-primary-600"></i>
                        Add New Administrator
                    </h1>
                    <p class="text-gray-600 mt-1">Grant admin privileges to a user</p>
                </div>
                <a href="{{ route('admin.admins.index') }}"
                    class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Admins
                </a>
            </div>
        </div>

        <!-- Tambahkan setelah header -->
        @if (session('success') && str_contains(session('success'), 'restored'))
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    <div>
                        <p class="text-blue-700">{{ session('success') }}</p>
                        <p class="text-sm text-blue-600 mt-1">The admin privileges were restored from previously deleted
                            record.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Available Users Info -->
        @if ($users->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mr-4"></i>
                    <div>
                        <h3 class="text-lg font-semibold text-yellow-800">No Available Users</h3>
                        <p class="text-yellow-700 mt-1">All users are already administrators or there are no users
                            available.</p>
                        <div class="mt-3 flex space-x-3">
                            <a href="{{ route('admin.users.index') }}"
                                class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm font-semibold hover:bg-yellow-700 transition-colors duration-200">
                                <i class="fas fa-users mr-2"></i>Manage Users
                            </a>
                            <a href="{{ route('admin.admins.index') }}"
                                class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition-colors duration-200">
                                <i class="fas fa-user-shield mr-2"></i>View Admins
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Create Form -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <form action="{{ route('admin.admins.store') }}" method="POST" id="createAdminForm">
                    @csrf

                    <!-- User Selection -->
                    <div class="mb-6">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Select User *
                            <span class="text-xs text-green-600 font-normal">
                                ({{ $users->count() }} users available)
                            </span>
                        </label>
                        <select name="user_id" id="user_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                            <option value="">Choose a user...</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" data-name="{{ $user->name }}"
                                    data-username="{{ $user->username }}" data-email="{{ $user->email }}"
                                    data-photo="{{ $user->profile_photo_url }}"
                                    {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ '@' . $user->username }}) - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="text-xs text-red-600 mt-2">{{ $message }}</span>
                        @enderror

                        <!-- Selected User Preview -->
                        <div id="userPreview" class="hidden mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="flex items-center space-x-4">
                                <img id="previewPhoto" class="h-12 w-12 rounded-full border-2 border-primary-200">
                                <div>
                                    <h4 id="previewName" class="text-sm font-semibold text-gray-900"></h4>
                                    <p id="previewUsername" class="text-sm text-gray-600"></p>
                                    <p id="previewEmail" class="text-xs text-gray-500"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Simple Role Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            Admin Role *
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Super Admin Card -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="super_admin"
                                    {{ old('role') == 'super_admin' ? 'checked' : '' }} class="absolute opacity-0 w-0 h-0">
                                <div
                                    class="border-2 border-gray-200 rounded-xl p-5 hover:border-primary-400 hover:bg-primary-50 transition-all duration-200 
                                    {{ old('role') == 'super_admin' ? 'border-primary-500 bg-primary-50' : '' }}">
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
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Regular Admin Card -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="admin"
                                    {{ old('role') == 'admin' ? 'checked' : '' }} class="absolute opacity-0 w-0 h-0">
                                <div
                                    class="border-2 border-gray-200 rounded-xl p-5 hover:border-primary-400 hover:bg-primary-50 transition-all duration-200 
                                    {{ old('role') == 'admin' ? 'border-primary-500 bg-primary-50' : '' }}">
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
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <span class="text-xs text-red-600 mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.admins.index') }}"
                            class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>

                        <button type="submit"
                            class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md flex items-center">
                            <i class="fas fa-user-plus mr-2"></i>
                            Create Administrator
                        </button>
                    </div>
                </form>
            </div>
        @endif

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
            const userSelect = document.getElementById('user_id');
            const userPreview = document.getElementById('userPreview');
            const previewPhoto = document.getElementById('previewPhoto');
            const previewName = document.getElementById('previewName');
            const previewUsername = document.getElementById('previewUsername');
            const previewEmail = document.getElementById('previewEmail');
            const form = document.getElementById('createAdminForm');

            // User selection handler
            userSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];

                if (this.value) {
                    const name = selected.dataset.name || 'Unknown User';
                    const username = selected.dataset.username || 'unknown';
                    const email = selected.dataset.email || '-';
                    const photo = selected.dataset.photo || '{{ asset('images/default-avatar.png') }}';

                    previewName.textContent = name;
                    previewUsername.textContent = '@' + username.toLowerCase();
                    previewEmail.textContent = email;
                    previewPhoto.src = photo;

                    userPreview.classList.remove('hidden');
                } else {
                    userPreview.classList.add('hidden');
                }
            });

            // Auto-select first role if none selected
            const roleRadios = document.querySelectorAll('input[name="role"]');
            if (roleRadios.length > 0 && !document.querySelector('input[name="role"]:checked')) {
                roleRadios[0].checked = true;
            }

            // Form validation
            form.addEventListener('submit', function(e) {
                if (!userSelect.value) {
                    e.preventDefault();
                    alert('Please select a user.');
                    return;
                }

                if (!document.querySelector('input[name="role"]:checked')) {
                    e.preventDefault();
                    alert('Please select a role.');
                    return;
                }
            });

            // Enhanced card selection styling
            const roleCards = document.querySelectorAll('label.relative');
            roleCards.forEach(card => {
                const radio = card.querySelector('input[type="radio"]');

                card.addEventListener('click', function() {
                    // Remove selected style from all cards
                    roleCards.forEach(c => {
                        const cardDiv = c.querySelector('div');
                        cardDiv.classList.remove('border-primary-500', 'bg-primary-50');
                        cardDiv.classList.add('border-gray-200');
                    });

                    // Add selected style to clicked card
                    const selectedDiv = this.querySelector('div');
                    selectedDiv.classList.add('border-primary-500', 'bg-primary-50');
                    selectedDiv.classList.remove('border-gray-200');
                });

                // Initialize selected state
                if (radio.checked) {
                    const cardDiv = card.querySelector('div');
                    cardDiv.classList.add('border-primary-500', 'bg-primary-50');
                    cardDiv.classList.remove('border-gray-200');
                }
            });
        });
    </script>
@endpush
