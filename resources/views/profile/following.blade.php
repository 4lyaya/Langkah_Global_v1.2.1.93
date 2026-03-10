@extends('layouts.app')

@section('title', $user->name . "'s Following - LangkahGlobal")

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
                <!-- Back Button -->
                <div class="mb-6">
                    <button type="button" onclick="history.back()"
                        class="flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </button>
                </div>

                <div class="flex items-start space-x-4 mb-6">
                    <!-- Avatar -->
                    <a href="{{ route('profile.show', $user->username) }}" class="flex-shrink-0">
                        <img class="h-16 w-16 rounded-full border-2 border-primary-200" src="{{ $user->profile_photo_url }}"
                            alt="{{ $user->name }}">
                    </a>

                    <!-- User Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-1">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>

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
                        <p class="text-gray-600">{{ '@' . $user->username }}</p>
                        @if ($user->bio)
                            <p class="text-sm text-gray-500 mt-1">{{ $user->bio }}</p>
                        @endif
                    </div>
                </div>

                <!-- Stats -->
                <div class="flex border-t border-gray-200 pt-4 divide-x divide-gray-200">
                    <a href="{{ route('profile.followers', $user->username) }}"
                        class="flex-1 flex flex-col items-center text-center hover:text-primary-600 transition-colors duration-200">
                        <div class="text-xl font-bold text-gray-900">{{ $user->followers_count }}</div>
                        <div class="text-sm text-gray-600">Followers</div>
                    </a>
                    <a href="{{ route('profile.following', $user->username) }}"
                        class="flex-1 flex flex-col items-center text-center text-primary-600 font-semibold hover:text-primary-700 transition-colors duration-200">
                        <div class="text-xl font-bold text-primary-600">{{ $user->following_count }}</div>
                        <div class="text-sm text-gray-600">Following</div>
                    </a>
                </div>
            </div>

            <!-- Following List -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Following</h2>
                    <p class="text-sm text-gray-600">People who {{ $user->name }} follows</p>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse($following as $followedUser)
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4 flex-1 min-w-0">
                                    <a href="{{ route('profile.show', $followedUser->username) }}" class="flex-shrink-0">
                                        <img class="h-12 w-12 rounded-full border-2 border-primary-200"
                                            src="{{ $followedUser->profile_photo_url }}" alt="{{ $followedUser->name }}">
                                    </a>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <a href="{{ route('profile.show', $followedUser->username) }}"
                                                class="text-sm font-semibold text-gray-900 hover:text-primary-600 truncate">
                                                {{ $followedUser->name }}
                                            </a>
                                            {{-- Verified Badge --}}
                                            @if ($followedUser->email_verified_at)
                                                <span class="text-sky-500" title="Verified User">
                                                    <i class="fas fa-circle-check text-sm"></i>
                                                </span>
                                            @endif

                                            {{-- Role Badge --}}
                                            @if ($followedUser->isSuperAdmin())
                                                <span class="text-purple-600" title="Super Administrator">
                                                    <i class="fas fa-crown text-sm"></i>
                                                </span>
                                            @elseif ($followedUser->isAdmin())
                                                <span class="text-blue-600" title="Administrator">
                                                    <i class="fas fa-user-shield text-sm"></i>
                                                </span>
                                            @endif

                                            {{-- Private Account Badge --}}
                                            @if ($followedUser->is_private)
                                                <span class="text-blue-500" title="Private Account">
                                                    <i class="fas fa-eye-slash text-sm"></i>
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-600 truncate">{{ '@' . $followedUser->username }}</p>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $followedUser->bio }}</p>

                                        <!-- Following Stats -->
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span>{{ $followedUser->posts_count }} posts</span>
                                            <span>{{ $followedUser->followers_count }} followers</span>
                                            <span>{{ $followedUser->following_count }} following</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Follow/Unfollow Button -->
                                @if (auth()->check() && auth()->id() !== $followedUser->id)
                                    @php
                                        $isFollowing = auth()->user()->isFollowing($followedUser);
                                    @endphp
                                    <div class="flex-shrink-0 ml-4">
                                        <form
                                            action="{{ route($isFollowing ? 'users.unfollow' : 'users.follow', $followedUser) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 transform hover:-translate-y-0.5
                                                {{ $isFollowing ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' : 'bg-primary-600 text-white hover:bg-primary-700 shadow-md' }}">
                                                <i
                                                    class="fas {{ $isFollowing ? 'fa-user-check mr-2' : 'fa-user-plus mr-2' }}"></i>
                                                {{ $isFollowing ? __('Following') : __('Follow') }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-plus text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Not Following Anyone</h3>
                            <p class="text-gray-500 max-w-sm mx-auto">
                                When {{ $user->name }} follows someone, they'll appear here.
                            </p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if ($following->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $following->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
@endpush
