@extends('layouts.auth')

@section('title', 'Login | Modern App')

@section('content')
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-200 hover:shadow-2xl">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-10 text-center text-white">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-lock text-2xl"></i>
                </div>
            </div>
            <h1 class="text-2xl font-bold mb-2">Welcome Back</h1>
            <p class="text-primary-100 text-sm">Sign in to continue to your account</p>
        </div>

        <!-- Body -->
        <div class="px-8 py-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Login Input -->
                <div class="mb-6">
                    <label for="login" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-primary-600"></i>Email/Username/Phone
                    </label>
                    <input id="login" name="login" type="text" required autocomplete="username" autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('login') border-red-500 @enderror"
                        value="{{ old('login') }}" placeholder="Enter your email, username or phone">
                    @error('login')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-primary-600"></i>Password
                    </label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                        placeholder="Enter your password">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div
                    class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-3 sm:space-y-0">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200 flex items-center">
                            <i class="fas fa-key mr-1"></i>Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-semibold transition-all duration-200 transform hover:-translate-y-0.5 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>

                <!-- Register Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}"
                            class="text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200 ml-1">
                            Register here
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection
