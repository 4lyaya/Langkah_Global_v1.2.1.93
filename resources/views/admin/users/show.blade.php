@extends('layouts.admin')

@section('admin-title', __('User Profile') . ' - ' . $user->name)

@section('admin-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">User Profile</h1>
                        <p class="text-gray-600">User ID: #{{ $user->id }} • Registered
                            {{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.users.edit', $user) }}"
                        class="flex items-center px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Profile
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 transform hover:-translate-y-0.5">
                        <i class="fas fa-arrow-left mr-2"></i>
                        All Users
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Profile Header Card -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-6">
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                            class="w-24 h-24 rounded-full border-4 border-primary-200 mx-auto md:mx-0">
                        <div class="flex-1 text-center md:text-left">
                            <div
                                class="flex flex-col md:flex-row md:items-center md:justify-between space-y-2 md:space-y-0">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900 flex items-center space-x-1">
                                        <span>{{ $user->name }}</span>

                                        {{-- Verified Badge --}}
                                        @if ($user->email_verified_at)
                                            <span class="text-sky-500" title="Verified User">
                                                <i class="fas fa-circle-check"></i>
                                            </span>
                                        @endif
                                    </h1>
                                    <p class="text-gray-600">{{ '@' . $user->username }}</p>
                                </div>

                                <div class="flex items-center justify-center md:justify-end space-x-2">
                                    {{-- Role Badge: Super Admin or Admin --}}
                                    @if ($user->isSuperAdmin())
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-700 border border-purple-200">
                                            <i class="fas fa-crown mr-1.5"></i>
                                            Super Admin
                                        </span>
                                    @elseif ($user->isAdmin())
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700 border border-blue-200">
                                            <i class="fas fa-user-shield mr-1.5"></i>
                                            Admin
                                        </span>
                                    @endif

                                    {{-- Private / Public --}}
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border
                                        {{ $user->is_private
                                            ? 'bg-blue-50 text-blue-700 border-blue-200'
                                            : 'bg-green-50 text-green-700 border-green-200' }}">
                                        <i
                                            class="fas {{ $user->is_private ? 'fa-eye-slash mr-1.5' : 'fa-eye mr-1.5' }}"></i>
                                        {{ $user->is_private ? 'Private' : 'Public' }}
                                    </span>
                                </div>
                            </div>

                            @if ($user->bio)
                                <p class="mt-3 text-gray-700 leading-relaxed">{{ $user->bio }}</p>
                            @endif

                            <div class="flex items-center justify-center md:justify-start space-x-6 mt-4 text-sm">
                                <span
                                    class="flex items-center text-gray-600 hover:text-blue-600 transition-colors duration-200">
                                    <i class="fas fa-newspaper mr-2 text-blue-500"></i>
                                    {{ $user->posts_count }} Posts
                                </span>
                                <span
                                    class="flex items-center text-gray-600 hover:text-green-600 transition-colors duration-200">
                                    <i class="fas fa-users mr-2 text-green-500"></i>
                                    {{ $user->followers_count }} Followers
                                </span>
                                <span
                                    class="flex items-center text-gray-600 hover:text-purple-600 transition-colors duration-200">
                                    <i class="fas fa-user-plus mr-2 text-purple-500"></i>
                                    {{ $user->following_count }} Following
                                </span>
                            </div>

                            @if ($user->website)
                                <div class="mt-3 flex items-center justify-center md:justify-start">
                                    <a href="{{ $user->website }}" target="_blank"
                                        class="text-primary-600 hover:text-primary-500 text-sm flex items-center">
                                        <i class="fas fa-link mr-2"></i>
                                        {{ parse_url($user->website, PHP_URL_HOST) }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- User Statistics -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-primary-600"></i>
                        User Statistics
                    </h3>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="text-center p-4 bg-primary-50 rounded-xl border border-primary-200">
                            <div class="text-2xl font-bold text-primary-600">{{ $user->posts_count }}</div>
                            <div class="text-sm text-gray-600 flex items-center justify-center">
                                <i class="fas fa-newspaper mr-1.5 text-primary-500"></i>
                                Total Posts
                            </div>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-xl border border-green-200">
                            <div class="text-2xl font-bold text-green-600">{{ $totalLikes }}</div>
                            <div class="text-sm text-gray-600 flex items-center justify-center">
                                <i class="fas fa-heart mr-1.5 text-green-500"></i>
                                Total Likes
                            </div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl border border-blue-200">
                            <div class="text-2xl font-bold text-blue-600">{{ $totalComments }}</div>
                            <div class="text-sm text-gray-600 flex items-center justify-center">
                                <i class="fas fa-comment mr-1.5 text-blue-500"></i>
                                Total Comments
                            </div>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-xl border border-purple-200">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($avgEngagement, 1) }}</div>
                            <div class="text-sm text-gray-600 flex items-center justify-center">
                                <i class="fas fa-chart-line mr-1.5 text-purple-500"></i>
                                Avg Engagement
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-900 mb-2 flex items-center">
                                <i class="fas fa-calendar-plus mr-2 text-primary-600"></i>
                                Account Created
                            </h4>
                            <p class="text-sm text-gray-600">{{ $user->created_at->format('F j, Y') }}</p>
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="far fa-clock mr-1 text-xs"></i>
                                {{ $user->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-900 mb-2 flex items-center">
                                <i class="fas fa-calendar-check mr-2 text-primary-600"></i>
                                Last Updated
                            </h4>
                            <p class="text-sm text-gray-600">{{ $user->updated_at->format('F j, Y') }}</p>
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="far fa-clock mr-1 text-xs"></i>
                                {{ $user->updated_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-newspaper mr-2 text-primary-600"></i>
                            Recent Posts
                        </h3>
                        <span class="text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $user->posts_count }} total posts
                        </span>
                    </div>

                    @if ($posts->count() > 0)
                        <div class="space-y-4">
                            @foreach ($posts as $post)
                                <div
                                    class="border border-gray-200 rounded-xl p-4 transition-all duration-200 hover:border-primary-300 hover:bg-gray-50">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <p class="text-gray-800 text-sm mb-2 line-clamp-2 leading-relaxed">
                                                {{ $post->content }}
                                            </p>
                                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                <span
                                                    class="flex items-center hover:text-red-600 transition-colors duration-200 cursor-pointer">
                                                    <i class="fas fa-heart mr-1.5 text-red-500"></i>
                                                    {{ $post->likes_count }}
                                                </span>
                                                <span
                                                    class="flex items-center hover:text-primary-600 transition-colors duration-200 cursor-pointer">
                                                    <i class="fas fa-comment mr-1.5 text-primary-500"></i>
                                                    {{ $post->comments_count }}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="far fa-clock mr-1.5 text-gray-400"></i>
                                                    {{ $post->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}" alt="Post image"
                                                class="w-16 h-16 rounded-lg object-cover ml-4 border border-gray-200">
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($posts->hasPages())
                            <div class="mt-6">
                                {{ $posts->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-newspaper text-gray-400 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">No posts yet</h4>
                            <p class="text-gray-500">This user hasn't created any posts yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Account Information -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary-600"></i>
                        Account Information
                    </h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-envelope mr-2 text-primary-600"></i>
                                Email:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->email }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-phone mr-2 text-primary-600"></i>
                                Phone:
                            </span>
                            <span class="text-gray-900 font-medium">{{ $user->phone ?: 'Not provided' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-language mr-2 text-primary-600"></i>
                                Language:
                            </span>
                            <span class="text-gray-900 font-medium">
                                @switch($user->language)
                                    @case('id')
                                        Indonesia
                                    @break

                                    @case('zh')
                                        中文
                                    @break

                                    @default
                                        English
                                @endswitch
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600 flex items-center">
                                <i class="fas fa-envelope mr-2 text-primary-600"></i>
                                Email Verified:
                            </span>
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
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2 text-primary-600"></i>
                        Quick Actions
                    </h3>

                    <div class="space-y-3">
                        <a href="{{ route('profile.show', $user) }}" target="_blank"
                            class="w-full flex items-center justify-between px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 transform hover:-translate-y-0.5">
                            <span class="flex items-center">
                                <i class="fas fa-external-link-alt mr-3 text-primary-600"></i>
                                View Public Profile
                            </span>
                            <i class="fas fa-arrow-up-right-from-square text-gray-400"></i>
                        </a>

                        @if (auth()->user()->isSuperAdmin() && !$user->is(auth()->user()))
                            <form action="{{ route('admin.users.impersonate', $user) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center justify-between px-4 py-3 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-all duration-200 transform hover:-translate-y-0.5 impersonate-btn"
                                    onclick="return confirm('Are you sure you want to impersonate this user? You will be logged in as this user until you stop impersonating.')">
                                    <span class="flex items-center">
                                        <i class="fas fa-user-secret mr-3 text-blue-600"></i>
                                        Impersonate User
                                    </span>
                                    <i class="fas fa-user-check text-blue-400"></i>
                                </button>
                            </form>
                        @endif

                        @if (!$user->isAdmin())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full flex items-center justify-between px-4 py-3 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-all duration-200 transform hover:-translate-y-0.5"
                                    onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                    <span class="flex items-center">
                                        <i class="fas fa-trash mr-3 text-red-600"></i>
                                        Delete User
                                    </span>
                                    <i class="fas fa-trash-can text-red-400"></i>
                                </button>
                            </form>
                        @else
                            <div class="w-full px-4 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm flex items-center">
                                <i class="fas fa-shield-alt mr-3 text-gray-400"></i>
                                Admin users cannot be deleted
                            </div>
                        @endif
                    </div>
                </div>

                <!-- System Information -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-cog mr-2 text-primary-600"></i>
                        System Information
                    </h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">User ID:</span>
                            <span class="text-gray-900 font-medium">#{{ $user->id }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Account Type:</span>
                            <span
                                class="text-gray-900 font-medium">{{ $user->isAdmin() ? 'Administrator' : 'Regular User' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600">Registration IP:</span>
                            <span class="text-gray-900 font-medium">{{ $user->registration_ip ?: 'Not available' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600">Last Login:</span>
                            <span
                                class="text-gray-900 font-medium">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</span>
                        </div>
                    </div>
                </div>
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

        /* Custom pagination styling */
        .pagination {
            display: flex;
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading state to impersonate button
            const impersonateButtons = document.querySelectorAll('.impersonate-btn');
            impersonateButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const originalContent = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i> Impersonating...';
                    this.disabled = true;

                    setTimeout(() => {
                        this.innerHTML = originalContent;
                        this.disabled = false;
                    }, 3000);
                });
            });

            // Add hover effects to post cards
            const postCards = document.querySelectorAll('.border.border-gray-200.rounded-xl');
            postCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow =
                        '0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });
        });
    </script>
@endpush
