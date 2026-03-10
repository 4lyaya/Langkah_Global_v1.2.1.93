@extends('layouts.admin')

@section('admin-title', __('Edit User') . ' - ' . $user->name)

@section('admin-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-edit text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
                        <p class="text-gray-600">User ID: #{{ $user->id }} • Last updated
                            {{ $user->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.users.show', $user) }}"
                        class="flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 transform hover:-translate-y-0.5">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Profile
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 transform hover:-translate-y-0.5">
                        <i class="fas fa-users mr-2"></i>
                        All Users
                    </a>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <strong>Please fix the following errors:</strong>
                </div>
                <ul class="list-disc list-inside ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user-cog mr-2 text-primary-600"></i>
                        User Information
                    </h3>

                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="bg-primary-50 rounded-xl p-4 mb-6 border border-primary-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-id-card mr-2 text-primary-600"></i>
                                Basic Information
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Full Name *
                                    </label>
                                    <input type="text" name="name" id="name"
                                        value="{{ old('name', $user->name) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                                        placeholder="Enter full name">
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                                        Username *
                                    </label>
                                    <input type="text" name="username" id="username"
                                        value="{{ old('username', $user->username) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('username') border-red-500 @enderror"
                                        placeholder="Enter username">
                                    @error('username')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-blue-50 rounded-xl p-4 mb-6 border border-blue-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-address-book mr-2 text-blue-600"></i>
                                Contact Information
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address *
                                    </label>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email', $user->email) }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                                        placeholder="user@example.com">
                                    @error('email')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                        Phone Number
                                    </label>
                                    <input type="tel" name="phone" id="phone"
                                        value="{{ old('phone', $user->phone) }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('phone') border-red-500 @enderror"
                                        placeholder="+1 (555) 123-4567">
                                    @error('phone')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="bg-green-50 rounded-xl p-4 mb-6 border border-green-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-green-600"></i>
                                Additional Information
                            </h4>

                            <div class="mb-4">
                                <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
                                    Bio
                                </label>
                                <textarea name="bio" id="bio" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('bio') border-red-500 @enderror"
                                    placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500 flex items-center">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Maximum 500 characters
                                </p>
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700 mb-2">
                                    Website
                                </label>
                                <input type="url" name="website" id="website"
                                    value="{{ old('website', $user->website) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('website') border-red-500 @enderror"
                                    placeholder="https://example.com">
                                @error('website')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Preferences -->
                        <div class="bg-purple-50 rounded-xl p-4 mb-6 border border-purple-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-cog mr-2 text-purple-600"></i>
                                Preferences
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="language" class="block text-sm font-medium text-gray-700 mb-2">
                                        Language *
                                    </label>
                                    <select name="language" id="language" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('language') border-red-500 @enderror">
                                        <option value="en"
                                            {{ old('language', $user->language) == 'en' ? 'selected' : '' }}>English
                                        </option>
                                        <option value="id"
                                            {{ old('language', $user->language) == 'id' ? 'selected' : '' }}>Indonesia
                                        </option>
                                        <option value="zh"
                                            {{ old('language', $user->language) == 'zh' ? 'selected' : '' }}>中文</option>
                                    </select>
                                    @error('language')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Privacy Settings -->
                        <div class="bg-yellow-50 rounded-xl p-4 mb-6 border border-yellow-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-shield-alt mr-2 text-yellow-600"></i>
                                Privacy Settings
                            </h4>

                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <input type="checkbox" name="is_private" id="is_private" value="1"
                                        {{ old('is_private', $user->is_private) ? 'checked' : '' }}
                                        class="mt-1 w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <div>
                                        <label for="is_private" class="block text-sm font-medium text-gray-700">
                                            Make account private
                                        </label>
                                        <p class="text-sm text-gray-500 mt-1">
                                            When account is private, only approved followers can see posts and profile
                                            information.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <input type="checkbox" name="dark_mode" id="dark_mode" value="1"
                                        {{ old('dark_mode', $user->dark_mode) ? 'checked' : '' }}
                                        class="mt-1 w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <div>
                                        <label for="dark_mode" class="block text-sm font-medium text-gray-700">
                                            Enable dark mode
                                        </label>
                                        <p class="text-sm text-gray-500 mt-1">
                                            User will see the interface in dark theme if enabled.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div
                            class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.users.show', $user) }}"
                                class="flex items-center px-8 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 transform hover:-translate-y-0.5">
                                <i class="fas fa-times mr-2"></i>
                                Cancel
                            </a>
                            <button type="submit"
                                class="flex items-center px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 shadow-md">
                                <i class="fas fa-save mr-2"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- User Summary -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-circle mr-2 text-primary-600"></i>
                        User Summary
                    </h3>

                    <div class="text-center mb-4">
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                            class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-primary-300">
                        <h4 class="text-sm font-semibold text-gray-900">{{ $user->name }}</h4>
                        <p class="text-sm text-gray-600">{{ '@' . $user->username }}</p>
                        <p class="text-xs text-gray-500 mt-1 flex items-center justify-center">
                            <i class="fas fa-hashtag mr-1 text-xs"></i>
                            ID: #{{ $user->id }}
                        </p>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-calendar-plus mr-2 text-primary-600"></i>
                                Member since:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-clock mr-2 text-primary-600"></i>
                                Last updated:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->updated_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-newspaper mr-2 text-primary-600"></i>
                                Posts:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->posts_count }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-users mr-2 text-primary-600"></i>
                                Followers:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->followers_count }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-user-plus mr-2 text-primary-600"></i>
                                Following:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->following_count }}</span>
                        </div>
                    </div>
                </div>

                <!-- Account Status -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-line mr-2 text-primary-600"></i>
                        Account Status
                    </h3>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Email Verified:</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $user->email_verified_at
                                ? 'bg-green-100 text-green-700 border border-green-200'
                                : 'bg-yellow-100 text-yellow-700 border border-yellow-200' }}">
                                <i
                                    class="fas {{ $user->email_verified_at ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-1 text-xs"></i>
                                {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Account Status:</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 border border-green-200">
                                <i class="fas fa-check-circle mr-1 text-xs"></i>
                                Active
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">Admin Role:</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $user->isAdmin()
                                ? 'bg-purple-100 text-purple-700 border border-purple-200'
                                : 'bg-gray-100 text-gray-700 border border-gray-200' }}">
                                <i class="fas {{ $user->isAdmin() ? 'fa-shield-alt' : 'fa-user' }} mr-1 text-xs"></i>
                                {{ $user->isAdmin() ? 'Administrator' : 'Regular User' }}
                            </span>
                        </div>
                    </div>

                    @if ($user->isAdmin())
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('admin.admins.index') }}"
                                class="w-full flex items-center justify-center px-4 py-3 bg-purple-600 text-white rounded-xl font-semibold hover:bg-purple-700 transition-all duration-200 transform hover:-translate-y-0.5">
                                <i class="fas fa-shield-alt mr-2"></i>
                                Manage Admin Settings
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Danger Zone -->
                <div class="bg-white rounded-2xl shadow-md p-6 border border-red-300">
                    <h3 class="text-lg font-semibold text-red-600 mb-4 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Danger Zone
                    </h3>

                    @if (!$user->isAdmin())
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-3">
                                Once you delete this account, there is no going back. Please be certain.
                            </p>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-all duration-200 transform hover:-translate-y-0.5"
                                    onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                    <i class="fas fa-trash mr-2"></i>
                                    Delete User Account
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="mb-4">
                            <p class="text-sm text-yellow-600 mb-3">
                                Admin accounts cannot be deleted from here. Please remove admin privileges first.
                            </p>
                            <button disabled
                                class="w-full flex items-center justify-center px-4 py-3 bg-gray-400 text-white rounded-xl cursor-not-allowed">
                                <i class="fas fa-ban mr-2"></i>
                                Delete Disabled for Admins
                            </button>
                        </div>
                    @endif

                    @if (auth()->user()->isSuperAdmin() && !$user->is(auth()->user()))
                        <div class="pt-4 border-t border-red-200">
                            <p class="text-sm text-gray-600 mb-3">
                                Impersonate this user to experience the platform from their perspective.
                            </p>
                            <form action="{{ route('admin.users.impersonate', $user) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-all duration-200 transform hover:-translate-y-0.5 impersonate-btn"
                                    onclick="return confirm('Are you sure you want to impersonate this user? You will be logged in as this user until you stop impersonating.')">
                                    <i class="fas fa-user-secret mr-2"></i>
                                    Impersonate User
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Username availability check
            const usernameInput = document.getElementById('username');
            const usernameFeedback = document.createElement('div');
            usernameFeedback.className = 'mt-2 text-sm';
            usernameInput.parentNode.appendChild(usernameFeedback);

            usernameInput.addEventListener('blur', function() {
                const username = this.value;
                if (username.length < 3) {
                    usernameFeedback.className = 'mt-2 text-sm text-yellow-600';
                    usernameFeedback.innerHTML =
                        '<i class="fas fa-exclamation-triangle mr-1"></i>Username must be at least 3 characters';
                    return;
                }

                // Show loading state
                usernameFeedback.className = 'mt-2 text-sm text-blue-600';
                usernameFeedback.innerHTML =
                    '<i class="fas fa-spinner fa-spin mr-1"></i>Checking username...';

                // Check username availability via AJAX
                fetch(`/api/check-username?username=${username}&user_id={{ $user->id }}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.available) {
                            usernameFeedback.className = 'mt-2 text-sm text-green-600';
                            usernameFeedback.innerHTML =
                                '<i class="fas fa-check-circle mr-1"></i>Username is available';
                        } else {
                            usernameFeedback.className = 'mt-2 text-sm text-red-600';
                            usernameFeedback.innerHTML =
                                '<i class="fas fa-times-circle mr-1"></i>Username is already taken';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        usernameFeedback.className = 'mt-2 text-sm text-red-600';
                        usernameFeedback.innerHTML =
                            '<i class="fas fa-exclamation-circle mr-1"></i>Error checking username';
                    });
            });

            // Email format validation
            const emailInput = document.getElementById('email');
            const emailFeedback = document.createElement('div');
            emailFeedback.className = 'mt-2 text-sm';
            emailInput.parentNode.appendChild(emailFeedback);

            emailInput.addEventListener('blur', function() {
                const email = this.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailRegex.test(email)) {
                    emailFeedback.className = 'mt-2 text-sm text-red-600';
                    emailFeedback.innerHTML =
                        '<i class="fas fa-times-circle mr-1"></i>Please enter a valid email address';
                } else {
                    emailFeedback.className = 'mt-2 text-sm text-green-600';
                    emailFeedback.innerHTML = '<i class="fas fa-check-circle mr-1"></i>Valid email format';
                }
            });

            // Character counter for bio
            const bioTextarea = document.getElementById('bio');
            const bioCounter = document.createElement('div');
            bioCounter.className = 'text-right text-xs text-gray-500 mt-1';
            bioTextarea.parentNode.appendChild(bioCounter);

            function updateBioCounter() {
                const length = bioTextarea.value.length;
                const maxLength = 500;
                bioCounter.textContent = `${length}/${maxLength} characters`;

                if (length > maxLength) {
                    bioCounter.className = 'text-right text-xs text-red-500 mt-1';
                } else if (length > maxLength * 0.8) {
                    bioCounter.className = 'text-right text-xs text-yellow-500 mt-1';
                } else {
                    bioCounter.className = 'text-right text-xs text-gray-500 mt-1';
                }
            }

            bioTextarea.addEventListener('input', updateBioCounter);
            updateBioCounter(); // Initialize counter

            // Add loading state to impersonate button
            const impersonateButtons = document.querySelectorAll('.impersonate-btn');
            impersonateButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const originalContent = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Impersonating...';
                    this.disabled = true;

                    setTimeout(() => {
                        this.innerHTML = originalContent;
                        this.disabled = false;
                    }, 3000);
                });
            });
        });
    </script>
@endpush
