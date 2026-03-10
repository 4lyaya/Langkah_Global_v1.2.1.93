@extends('layouts.app')

@section('title', __('Edit Profile'))

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Main Form Card -->
        <div class="bg-white rounded-2xl shadow-md p-8 mb-6 transition-all duration-200 hover:shadow-lg">
            <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                <i class="fas fa-user-edit mr-3 text-primary-600"></i>
                Edit Profile
            </h2>
            <p class="text-gray-600 mb-8">Update your personal information and preferences</p>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-600"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message -->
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

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Profile Photo Section -->
                <div class="bg-primary-50 rounded-2xl p-6 border border-primary-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-camera mr-2 text-primary-600"></i>
                        Profile Photo
                    </h3>
                    <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                        <div class="shrink-0">
                            <img id="profilePhotoPreview"
                                class="h-32 w-32 object-cover rounded-full border-4 border-primary-200 shadow-lg"
                                src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Upload New Photo
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-600 file:text-white hover:file:bg-primary-700 transition-all duration-200"
                                onchange="previewProfilePhoto(event)">
                            <p class="mt-2 text-sm text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                JPG, PNG or GIF. Maximum file size: 2MB
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user-circle mr-2 text-primary-600"></i>
                        Basic Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-signature mr-2 text-primary-600 text-xs"></i>
                                Full Name *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                                placeholder="Enter your full name">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-at mr-2 text-primary-600 text-xs"></i>
                                Username *
                            </label>
                            <input type="text" name="username" id="username"
                                value="{{ old('username', $user->username) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('username') border-red-500 @enderror"
                                placeholder="Choose a username">
                            @error('username')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-envelope mr-2 text-primary-600 text-xs"></i>
                                Email Address *
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                                placeholder="your@email.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-phone mr-2 text-primary-600 text-xs"></i>
                                Phone Number
                            </label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('phone') border-red-500 @enderror"
                                placeholder="+1 (555) 123-4567">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Birthdate -->
                        <div>
                            <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-birthday-cake mr-2 text-primary-600 text-xs"></i>
                                Birthdate
                            </label>
                            <input type="date" name="birthdate" id="birthdate"
                                value="{{ old('birthdate', $user->birthdate ? $user->birthdate->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('birthdate') border-red-500 @enderror">
                            @error('birthdate')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Language -->
                        <div>
                            <label for="language" class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-language mr-2 text-primary-600 text-xs"></i>
                                Language *
                            </label>
                            <select name="language" id="language" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('language') border-red-500 @enderror">
                                <option value="en" {{ old('language', $user->language) == 'en' ? 'selected' : '' }}>
                                    English</option>
                                <option value="id" {{ old('language', $user->language) == 'id' ? 'selected' : '' }}>
                                    Indonesia</option>
                                <option value="zh" {{ old('language', $user->language) == 'zh' ? 'selected' : '' }}>中文
                                </option>
                            </select>
                            @error('language')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Bio Section -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-pencil-alt mr-2 text-primary-600"></i>
                        About Me
                    </h3>
                    <div>
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
                            Bio
                        </label>
                        <textarea name="bio" id="bio" rows="4"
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
                </div>

                <!-- Website Section -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-link mr-2 text-primary-600"></i>
                        Website
                    </h3>
                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700 mb-2">
                            Personal Website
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

                <!-- Action Buttons -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 pt-6 border-t border-gray-200">
                    <a href="{{ route('profile.show', $user) }}"
                        class="flex items-center px-8 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 transform hover:-translate-y-0.5">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Profile
                    </a>
                    <button type="submit"
                        class="flex items-center px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 shadow-md">
                        <i class="fas fa-save mr-2"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Danger Zone -->
        <div x-data="{ open: false }"
            class="bg-white rounded-2xl shadow-md p-8 border border-red-300 transition-all duration-200 hover:shadow-lg">
            <h3 class="text-2xl font-bold text-red-600 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle mr-3"></i>
                Danger Zone
            </h3>

            <div class="flex flex-col lg:flex-row items-center justify-between space-y-4 lg:space-y-0">
                <div class="text-center lg:text-left">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Delete Account</h4>
                    <p class="text-gray-600 max-w-2xl">
                        Once you delete your account, there is no going back. All your data, posts, and information will be
                        permanently removed from our servers.
                    </p>
                </div>
                <button @click="open = true"
                    class="flex items-center px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Account
                </button>
            </div>

            <!-- Delete Account Modal -->
            <div x-show="open" x-cloak
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
                @click.self="open = false">
                <div class="bg-white rounded-2xl p-8 w-full max-w-md transform transition-all duration-200 scale-95"
                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Delete Account</h3>
                        <p class="text-gray-600">
                            Are you sure you want to delete your account? This action cannot be undone.
                        </p>
                    </div>

                    <form action="{{ route('profile.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="mb-6">
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Enter your password to confirm
                            </label>
                            <input type="password" name="confirm_password" id="confirm_password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200"
                                placeholder="Your password">
                        </div>

                        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                            <button type="button" @click="open = false"
                                class="flex-1 flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200">
                                <i class="fas fa-times mr-2"></i>
                                Cancel
                            </button>
                            <button type="submit"
                                class="flex-1 flex items-center justify-center px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-all duration-200 transform hover:-translate-y-0.5">
                                <i class="fas fa-trash mr-2"></i>
                                Delete Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function previewProfilePhoto(event) {
            const input = event.target;
            const preview = document.getElementById('profilePhotoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Character counter for bio
        const bioTextarea = document.getElementById('bio');
        if (bioTextarea) {
            bioTextarea.addEventListener('input', function() {
                const maxLength = 500;
                const currentLength = this.value.length;

                if (currentLength > maxLength) {
                    this.value = this.value.substring(0, maxLength);
                }
            });
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Custom file input styling */
        input[type="file"]::-webkit-file-upload-button {
            background: #0ea5e9;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background: #0284c7;
        }
    </style>
@endpush
