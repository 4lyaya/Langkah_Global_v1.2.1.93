@extends('layouts.admin')

@section('admin-title', __('Admin Dashboard'))

@section('admin-content')
    <div class="space-y-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Users Card -->
            <div class="bg-white rounded-2xl shadow-md p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $stats['users'] }}</h2>
                        <p class="text-sm text-gray-600">{{ __('Total Users') }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1 text-xs"></i>
                        <span>Growing</span>
                    </div>
                </div>
            </div>

            <!-- Posts Card -->
            <div class="bg-white rounded-2xl shadow-md p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-green-100 text-green-600">
                        <i class="fas fa-newspaper text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $stats['posts'] }}</h2>
                        <p class="text-sm text-gray-600">{{ __('Total Posts') }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1 text-xs"></i>
                        <span>Active</span>
                    </div>
                </div>
            </div>

            <!-- Comments Card -->
            <div class="bg-white rounded-2xl shadow-md p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600">
                        <i class="fas fa-comments text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $stats['comments'] }}</h2>
                        <p class="text-sm text-gray-600">{{ __('Total Comments') }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1 text-xs"></i>
                        <span>Engaged</span>
                    </div>
                </div>
            </div>

            <!-- Admins Card -->
            <div class="bg-white rounded-2xl shadow-md p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-red-100 text-red-600">
                        <i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $stats['admins'] }}</h2>
                        <p class="text-sm text-gray-600">{{ __('Total Admins') }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center text-sm text-blue-600">
                        <i class="fas fa-shield-alt mr-1 text-xs"></i>
                        <span>Protected</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Users -->
            <div class="bg-white rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-clock mr-2 text-primary-600"></i>
                            {{ __('Recent Users') }}
                        </h3>
                        <a href="{{ route('admin.users.index') }}"
                            class="text-sm text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200">
                            View All
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentUsers as $user)
                        <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                    class="w-12 h-12 rounded-full border-2 border-primary-200">

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-1">
                                        <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</h4>

                                        {{-- Verified Badge --}}
                                        @if ($user->email_verified_at)
                                            <span class="text-sky-500" title="Verified User">
                                                <i class="fas fa-circle-check text-xs"></i>
                                            </span>
                                        @endif

                                        {{-- Admin & Super Admin Badges --}}
                                        @if ($user->isSuperAdmin())
                                            <span class="text-purple-600" title="Super Administrator">
                                                <i class="fas fa-crown text-xs"></i>
                                            </span>
                                        @elseif ($user->isAdmin())
                                            <span class="text-blue-600" title="Administrator">
                                                <i class="fas fa-user-shield text-xs"></i>
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-gray-600 text-sm mt-1">{{ '@' . $user->username }}</p>

                                    <p class="text-xs text-gray-500 mt-1 flex items-center">
                                        <i class="far fa-clock mr-1 text-xs"></i>
                                        Joined {{ $user->created_at->diffForHumans() }}
                                    </p>

                                    {{-- Private/Public Status --}}
                                    <p class="text-xs mt-1">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full font-medium
                            {{ $user->is_private ? 'bg-blue-50 text-blue-700' : 'bg-green-50 text-green-700' }}">
                                            <i
                                                class="fas {{ $user->is_private ? 'fa-eye-slash' : 'fa-eye' }} mr-1 text-xs"></i>
                                            {{ $user->is_private ? 'Private' : 'Public' }}
                                        </span>
                                    </p>
                                </div>

                                <div class="text-right">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-users text-gray-400 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">No Users Yet</h4>
                            <p class="text-gray-500">When users register, they'll appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Admins -->
            <div class="bg-white rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-shield mr-2 text-primary-600"></i>
                            {{ __('Recent Admins') }}
                        </h3>
                        @if (auth()->user()->isSuperAdmin())
                            <a href="{{ route('admin.admins.index') }}"
                                class="text-sm text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200">
                                Manage
                            </a>
                        @endif
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentAdmins as $admin)
                        <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                {{-- Admin Info --}}
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $admin->user->profile_photo_url }}" alt="{{ $admin->user->name }}"
                                        class="w-12 h-12 rounded-full border-2 border-primary-200">
                                    <div class="flex flex-col">
                                        <h4 class="text-sm font-semibold text-gray-900 flex items-center space-x-1">
                                            <span>{{ $admin->user->name }}</span>

                                            @if ($admin->user->email_verified_at)
                                                <span class="text-sky-500" title="Verified">
                                                    <i class="fas fa-circle-check text-xs"></i>
                                                </span>
                                            @endif

                                            @if ($admin->role === 'super_admin')
                                                <span class="text-purple-600" title="Super Administrator">
                                                    <i class="fas fa-crown text-xs"></i>
                                                </span>
                                            @else
                                                <span class="text-blue-600" title="Administrator">
                                                    <i class="fas fa-user-shield text-xs"></i>
                                                </span>
                                            @endif
                                        </h4>
                                        <p class="text-sm text-gray-600">{{ $admin->user->email }}</p>
                                    </div>
                                </div>

                                {{-- Role Badge --}}
                                @php
                                    $isSuper = $admin->role === 'super_admin';
                                    $roleLabel = $isSuper ? 'Super Admin' : 'Admin';
                                    $badgeClass = $isSuper
                                        ? 'bg-purple-100 text-purple-800 border border-purple-200'
                                        : 'bg-blue-100 text-blue-800 border border-blue-200';
                                    $iconClass = $isSuper ? 'fa-crown' : 'fa-user-shield';
                                @endphp

                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    <i class="fas {{ $iconClass }} mr-1 text-xs"></i>
                                    {{ $roleLabel }}
                                </span>
                            </div>

                            {{-- Added date --}}
                            <div class="mt-3 flex items-center text-xs text-gray-500">
                                <i class="far fa-calendar mr-1"></i>
                                <span>Added {{ $admin->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-shield text-gray-400 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">No Admins</h4>
                            <p class="text-gray-500">Admin users will appear here when added.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        {{-- <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-bolt mr-2 text-primary-600"></i>
                Quick Actions
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.users.create') }}"
                    class="flex items-center p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition-colors duration-200 group">
                    <div
                        class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center mr-3 group-hover:bg-primary-700 transition-colors duration-200">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Add User</h4>
                        <p class="text-sm text-gray-600">Create new user</p>
                    </div>
                </a>

                <a href="{{ route('admin.posts.create') }}"
                    class="flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-colors duration-200 group">
                    <div
                        class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-700 transition-colors duration-200">
                        <i class="fas fa-plus text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Create Post</h4>
                        <p class="text-sm text-gray-600">Add new content</p>
                    </div>
                </a>

                @if (auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.admins.create') }}"
                        class="flex items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors duration-200 group">
                        <div
                            class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-700 transition-colors duration-200">
                            <i class="fas fa-user-shield text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">Add Admin</h4>
                            <p class="text-sm text-gray-600">Grant admin access</p>
                        </div>
                    </a>
                @endif

                <a href="{{ route('admin.settings') }}"
                    class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 group">
                    <div
                        class="w-10 h-10 bg-gray-600 rounded-lg flex items-center justify-center mr-3 group-hover:bg-gray-700 transition-colors duration-200">
                        <i class="fas fa-cog text-white text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Settings</h4>
                        <p class="text-sm text-gray-600">System configuration</p>
                    </div>
                </a>
            </div>
        </div> --}}
    </div>
@endsection
