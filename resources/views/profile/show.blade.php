@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Profile Header -->
        <div class="bg-white rounded-2xl shadow-md p-8 mb-8 transition-all duration-200 hover:shadow-lg">

            <!-- Back Button -->
            @if (auth()->check() && auth()->id() !== $user->id)
                <div class="mb-6">
                    <button type="button" onclick="history.back()"
                        class="flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </button>
                </div>
            @endif

            <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                <!-- Profile Photo -->
                <div class="flex-shrink-0">
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                        class="w-32 h-32 rounded-full border-4 border-primary-200 shadow-lg">
                </div>

                <!-- Profile Info -->
                <div class="flex-1 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                        <div class="mb-4 md:mb-0">
                            <div class="flex items-center space-x-2">
                                <h1 class="text-3xl font-bold text-gray-900 truncate">{{ $user->name }}</h1>

                                {{-- Verified Badge --}}
                                @if ($user->email_verified_at)
                                    <span class="text-sky-500" title="Verified User">
                                        <i class="fas fa-circle-check text-sm"></i>
                                    </span>
                                @endif

                                {{-- Role Badge: Super Admin vs Admin --}}
                                @if ($user->isSuperAdmin())
                                    <span class="text-purple-600" title="Super Administrator">
                                        <i class="fas fa-crown text-sm"></i>
                                    </span>
                                @elseif ($user->isAdmin())
                                    <span class="text-blue-600" title="Administrator">
                                        <i class="fas fa-user-shield text-sm"></i>
                                    </span>
                                @endif
                            </div>

                            <p class="text-gray-600 text-lg mt-1 truncate">{{ '@' . $user->username }}</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center space-x-3 justify-center md:justify-start relative z-10">
                            @if (auth()->id() !== $user->id)
                                <form action="{{ route($isFollowing ? 'users.unfollow' : 'users.follow', $user) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 transform hover:-translate-y-0.5 {{ $isFollowing ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' : 'bg-primary-600 text-white hover:bg-primary-700 shadow-md' }}">
                                        <i class="fas {{ $isFollowing ? 'fa-user-check mr-2' : 'fa-user-plus mr-2' }}"></i>
                                        {{ $isFollowing ? __('Following') : __('Follow') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('profile.edit') }}"
                                    class="px-6 py-2 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md flex items-center">
                                    <i class="fas fa-edit mr-2"></i>
                                    {{ __('Edit Profile') }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Bio -->
                    @if ($user->bio)
                        <p class="text-gray-700 text-lg leading-relaxed mb-6 max-w-2xl">{{ $user->bio }}</p>
                    @endif

                    <!-- Stats -->
                    <div class="flex items-center justify-center md:justify-start space-x-8 text-center">
                        <a href="{{ route('profile.followers', $user) }}"
                            class="group hover:text-primary-600 transition-colors duration-200">
                            <div class="text-2xl font-bold text-gray-900 group-hover:text-primary-600">
                                {{ $user->followers()->count() }}
                            </div>
                            <div class="text-gray-600 text-sm">{{ __('Followers') }}</div>
                        </a>

                        <a href="{{ route('profile.following', $user) }}"
                            class="group hover:text-primary-600 transition-colors duration-200">
                            <div class="text-2xl font-bold text-gray-900 group-hover:text-primary-600">
                                {{ $user->following()->count() }}
                            </div>
                            <div class="text-gray-600 text-sm">{{ __('Following') }}</div>
                        </a>

                        <div class="group">
                            <div class="text-2xl font-bold text-gray-900">
                                {{ $user->posts()->count() }}
                            </div>
                            <div class="text-gray-600 text-sm">{{ __('Posts') }}</div>
                        </div>
                    </div>

                    <!-- Website -->
                    @if ($user->website)
                        <div class="mt-6 flex items-center justify-center md:justify-start">
                            <a href="{{ $user->website }}" target="_blank"
                                class="text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200 flex items-center">
                                <i class="fas fa-link mr-2"></i>
                                {{ parse_url($user->website, PHP_URL_HOST) }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Posts Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-images mr-3 text-primary-600"></i>
                Posts
            </h2>

            <!-- Posts Grid - 1 Kolom -->
            @if ($posts->count() > 0)
                <div class="space-y-6">
                    @foreach ($posts as $post)
                        <div
                            class="bg-white rounded-2xl shadow-md overflow-hidden transition-all duration-200 hover:shadow-xl group">
                            @if ($post->image)
                                <!-- Post dengan gambar: layout horizontal (2 kolom) -->
                                <div class="flex flex-col md:flex-row">
                                    <!-- Image Container -->
                                    <div class="md:w-1/3 lg:w-1/4 overflow-hidden flex-shrink-0">
                                        <a href="{{ route('posts.show', $post) }}" class="block w-full h-full">
                                            <img src="{{ asset('storage/' . $post->image) }}" alt="Post image"
                                                class="w-full h-48 md:h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        </a>
                                    </div>

                                    <!-- Post Content -->
                                    <div class="flex-1 p-6 flex flex-col">
                                        <p class="text-gray-800 leading-relaxed mb-4 flex-grow text-lg">
                                            {{ $post->content }}
                                        </p>

                                        <div
                                            class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                                            <span class="flex items-center">
                                                <i class="far fa-clock mr-1 text-xs"></i>
                                                {{ $post->created_at->diffForHumans() }}
                                            </span>
                                            <div class="flex items-center space-x-4">
                                                <span
                                                    class="flex items-center hover:text-red-600 transition-colors duration-200 cursor-pointer">
                                                    <i class="far fa-heart mr-1 text-xs"></i>
                                                    {{ $post->likes_count }}
                                                </span>
                                                <span
                                                    class="flex items-center hover:text-primary-600 transition-colors duration-200 cursor-pointer">
                                                    <i class="far fa-comment mr-1 text-xs"></i>
                                                    {{ $post->comments_count }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Post tanpa gambar: layout vertikal penuh -->
                                <div class="p-6 flex flex-col">
                                    <p class="text-gray-800 leading-relaxed mb-4 text-lg">
                                        {{ $post->content }}
                                    </p>

                                    <div
                                        class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                                        <span class="flex items-center">
                                            <i class="far fa-clock mr-1 text-xs"></i>
                                            {{ $post->created_at->diffForHumans() }}
                                        </span>
                                        <div class="flex items-center space-x-4">
                                            <span
                                                class="flex items-center hover:text-red-600 transition-colors duration-200 cursor-pointer">
                                                <i class="far fa-heart mr-1 text-xs"></i>
                                                {{ $post->likes_count }}
                                            </span>
                                            <span
                                                class="flex items-center hover:text-primary-600 transition-colors duration-200 cursor-pointer">
                                                <i class="far fa-comment mr-1 text-xs"></i>
                                                {{ $post->comments_count }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-feather text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts yet</h3>
                    <p class="text-gray-500 mb-6">
                        When {{ $user->name }} shares posts, they'll appear here.
                    </p>
                    @if (auth()->id() === $user->id)
                        <a href="{{ route('timeline') }}"
                            class="inline-flex items-center px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md">
                            <i class="fas fa-plus mr-2"></i>
                            Go to Home
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if ($posts->hasPages())
            <div class="bg-white rounded-2xl shadow-md p-6">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        /* Custom pagination styling */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .pagination .page-item .page-link {
            padding: 0.5rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            color: #6b7280;
            transition: all 0.2s;
        }

        .pagination .page-item.active .page-link {
            background-color: #0ea5e9;
            border-color: #0ea5e9;
            color: white;
        }

        .pagination .page-item:not(.active) .page-link:hover {
            background-color: #f0f9ff;
            border-color: #0ea5e9;
            color: #0ea5e9;
        }
    </style>
@endpush
