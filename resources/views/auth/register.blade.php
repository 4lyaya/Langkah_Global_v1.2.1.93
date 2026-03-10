@extends('layouts.auth')

@section('title', 'Register | Modern App')

@section('content')
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-200 hover:shadow-2xl">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-10 text-center text-white">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
            </div>
            <h1 class="text-2xl font-bold mb-2">Create Account</h1>
            <p class="text-primary-100 text-sm">Fill in your details to get started</p>
        </div>

        <!-- Body -->
        <div class="px-8 py-8">
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <!-- Name & Username -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-primary-600"></i>Full Name
                        </label>
                        <input id="name" name="name" type="text" required autocomplete="name" autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                            value="{{ old('name') }}" placeholder="Enter your full name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-at mr-2 text-primary-600"></i>Username
                        </label>
                        <input id="username" name="username" type="text" required autocomplete="username"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('username') border-red-500 @enderror"
                            value="{{ old('username') }}" placeholder="Choose a username">
                        @error('username')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Email & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-primary-600"></i>Email Address
                        </label>
                        <input id="email" name="email" type="email" required autocomplete="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                            value="{{ old('email') }}" placeholder="Enter your email">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-primary-600"></i>Phone Number
                        </label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('phone') border-red-500 @enderror"
                            value="{{ old('phone') }}" placeholder="Enter your phone number">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Birthdate -->
                <div class="mb-4">
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-primary-600"></i>Birthdate
                    </label>
                    <input id="birthdate" name="birthdate" type="date" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('birthdate') border-red-500 @enderror"
                        value="{{ old('birthdate') }}">
                    @error('birthdate')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Profile Photo -->
                <div class="mb-4">
                    <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-camera mr-2 text-primary-600"></i>Profile Photo
                    </label>
                    <div class="relative">
                        <input id="profile_photo" name="profile_photo" type="file" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    </div>
                    @error('profile_photo')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password & Confirm Password -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="form-group">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-primary-600"></i>Password
                        </label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                            placeholder="Create a password">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-primary-600"></i>Confirm Password
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                            placeholder="Confirm your password">
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start mb-6">
                    <input id="terms" name="terms" type="checkbox" required
                        class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500 mt-1">
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        I agree to the
                        <a href="#"
                            class="text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200">
                            Terms and Conditions
                        </a>
                        and
                        <a href="#"
                            class="text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200">
                            Privacy Policy
                        </a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-semibold transition-all duration-200 transform hover:-translate-y-0.5 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i>Create Account
                </button>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}"
                            class="text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200 ml-1">
                            Login here
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection
