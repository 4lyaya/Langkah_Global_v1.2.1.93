<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LangkahGlobal Admin - {{ $title ?? __('Admin Panel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter antialiased bg-gray-50 text-gray-900">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="hidden md:flex md:w-64 flex-col bg-white shadow-lg border-r border-gray-200">
            <!-- Logo -->
            <div class="flex items-center justify-center h-20 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-shield-alt text-white text-lg"></i>
                    </div>
                    <h1 class="text-xl font-bold text-primary-600">Admin Panel</h1>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 overflow-y-auto bg-white">
                <nav class="mt-6">
                    <div class="px-4 space-y-2">
                        <!-- Dashboard - All admins can access -->
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-600' : '' }}">
                            <i
                                class="fas fa-tachometer-alt w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                            <span class="mx-4 font-medium">Dashboard</span>
                        </a>

                        <!-- Posts Management - Only with manage_posts permission -->
                        @can('manage_posts')
                            <a href="{{ route('admin.posts.index') }}"
                                class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.posts.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-600' : '' }}">
                                <i
                                    class="fas fa-newspaper w-5 h-5 {{ request()->routeIs('admin.posts.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                                <span class="mx-4 font-medium">Posts</span>
                            </a>
                        @endcan

                        <!-- Users Management - Only with manage_users permission -->
                        @can('manage_users')
                            <a href="{{ route('admin.users.index') }}"
                                class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-600' : '' }}">
                                <i
                                    class="fas fa-users w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                                <span class="mx-4 font-medium">Users</span>
                            </a>
                        @endcan

                        <!-- Admins Management - Only with manage_admins permission -->
                        @can('manage_admins')
                            <a href="{{ route('admin.admins.index') }}"
                                class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.admins.*') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-600' : '' }}">
                                <i
                                    class="fas fa-user-shield w-5 h-5 {{ request()->routeIs('admin.admins.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                                <span class="mx-4 font-medium">Admins</span>
                            </a>
                        @endcan

                        <!-- Analytics - Only with view_analytics permission -->
                        @can('view_analytics')
                            <a href="{{ route('admin.analytics') }}"
                                class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.analytics') ? 'bg-primary-50 text-primary-600 border-r-2 border-primary-600' : '' }}">
                                <i
                                    class="fas fa-chart-bar w-5 h-5 {{ request()->routeIs('admin.analytics') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                                <span class="mx-4 font-medium">Analytics</span>
                            </a>
                        @endcan

                        <!-- Back to Main Site -->
                        <div class="border-t border-gray-200 mt-4 pt-4">
                            <a href="{{ route('timeline') }}"
                                class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-gray-100 transition-all duration-200">
                                <i class="fas fa-arrow-left w-5 h-5 text-gray-500"></i>
                                <span class="mx-4 font-medium">Back to Site</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- User Info -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <img class="h-8 w-8 rounded-full border-2 border-primary-200"
                        src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">
                            {{ auth()->user()->admin && auth()->user()->admin->role === 'super_admin' ? 'Super Administrator' : 'Administrator' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="text-gray-600 hover:text-primary-600 p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>

                    <!-- Page Title & Breadcrumb -->
                    <div class="flex items-center space-x-4">
                        <h1 class="text-2xl font-bold text-gray-900">
                            @yield('admin-title', 'Admin Dashboard')
                        </h1>
                        @hasSection('admin-breadcrumb')
                            <span class="text-gray-400">/</span>
                            <nav class="flex" aria-label="Breadcrumb">
                                <ol class="flex items-center space-x-2">
                                    @yield('admin-breadcrumb')
                                </ol>
                            </nav>
                        @endif
                    </div>

                    <!-- Header Actions -->
                    <div class="flex items-center space-x-4">
                        @if (session()->has('impersonator_id'))
                            <form action="{{ route('admin.impersonate.stop') }}" method="POST" class="inline"
                                id="stopImpersonateForm">
                                @csrf
                                <button type="button" data-stop-impersonate
                                    class="relative z-50 bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition-all duration-200 flex items-center space-x-2">
                                    <i class="fas fa-user-shield"></i>
                                    <span>Stop Impersonate</span>
                                </button>
                            </form>
                        @endif

                        <!-- Notifications -->
                        <div x-data="{ openNotif: false }" class="relative">
                            <button @click="openNotif = !openNotif"
                                class="text-gray-600 hover:text-primary-600 transition-colors duration-200 relative p-2 rounded-lg hover:bg-gray-100">
                                <i class="fas fa-bell text-lg"></i>
                                @if (auth()->user()->unreadNotificationsCount() > 0)
                                    <span
                                        class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">
                                        {{ auth()->user()->unreadNotificationsCount() }}
                                    </span>
                                @endif
                            </button>

                            <!-- Notifications Dropdown -->
                            <div x-show="openNotif" @click.away="openNotif = false" x-transition
                                class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl z-50 border border-gray-200">
                                <div class="px-4 py-3 bg-primary-600 text-white rounded-t-xl">
                                    <h3 class="text-sm font-semibold">
                                        <i class="fas fa-bell mr-2"></i>Notifications
                                    </h3>
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    @forelse(auth()->user()->notifications->take(5) as $notification)
                                        <a href="#"
                                            class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100 transition-colors duration-200">
                                            <p class="text-sm text-gray-900">{{ $notification->data['message'] }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <i
                                                    class="far fa-clock mr-1"></i>{{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </a>
                                    @empty
                                        <div class="px-4 py-6 text-center">
                                            <i class="fas fa-bell-slash text-gray-300 text-2xl mb-2"></i>
                                            <p class="text-sm text-gray-500">No notifications</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="px-4 py-2 border-t border-gray-200 bg-gray-50 rounded-b-xl">
                                    <a href="{{ route('notifications.index') }}"
                                        class="text-sm text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200">
                                        View all notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User Dropdown -->
                        <div x-data="{ openUser: false }" class="relative">
                            <button @click="openUser = !openUser"
                                class="flex items-center space-x-3 text-sm rounded-lg hover:bg-gray-100 px-3 py-2 transition-colors duration-200">
                                <img class="h-8 w-8 rounded-full border-2 border-primary-200"
                                    src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                                <span
                                    class="text-gray-700 font-medium hidden lg:block">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </button>

                            <div x-show="openUser" @click.away="openUser = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 z-50 border border-gray-200">
                                <a href="{{ route('profile.show', auth()->user()) }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                    <i class="fas fa-user mr-3 text-primary-600"></i>Profile
                                </a>
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                    <i class="fas fa-cog mr-3 text-primary-600"></i>Settings
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <a href="{{ route('timeline') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                    <i class="fas fa-globe mr-3 text-primary-600"></i>Main Site
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile Sidebar Overlay -->
            <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden"
                @click="mobileMenuOpen = false">
            </div>

            <!-- Mobile Sidebar -->
            <div x-show="mobileMenuOpen" x-cloak x-transition
                class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50 md:hidden">
                <div class="flex items-center justify-center h-20 bg-white border-b border-gray-200">
                    <h1 class="text-xl font-bold text-primary-600">Admin Panel</h1>
                </div>
                <nav class="mt-6 px-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i
                            class="fas fa-tachometer-alt w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        <span class="mx-4 font-medium">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.posts.index') }}"
                        class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.posts.*') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i
                            class="fas fa-newspaper w-5 h-5 {{ request()->routeIs('admin.posts.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        <span class="mx-4 font-medium">Posts</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i
                            class="fas fa-users w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                        <span class="mx-4 font-medium">Users</span>
                    </a>
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.admins.index') }}"
                            class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-primary-50 transition-all duration-200 {{ request()->routeIs('admin.admins.*') ? 'bg-primary-50 text-primary-600' : '' }}">
                            <i
                                class="fas fa-user-shield w-5 h-5 {{ request()->routeIs('admin.admins.*') ? 'text-primary-600' : 'text-gray-500' }}"></i>
                            <span class="mx-4 font-medium">Admins</span>
                        </a>
                    @endif
                    <div class="border-t border-gray-200 mt-4 pt-4">
                        <a href="{{ route('timeline') }}"
                            class="flex items-center px-4 py-3 text-gray-700 rounded-xl hover:bg-gray-100 transition-all duration-200">
                            <i class="fas fa-arrow-left w-5 h-5 text-gray-500"></i>
                            <span class="mx-4 font-medium">Back to Site</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <!-- Success/Error Messages -->
                {{-- @if (session('success'))
                    <div
                        class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center">
                        <i class="fas fa-check-circle mr-3 text-green-600"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-red-600"></i>
                        {{ session('error') }}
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
                @endif --}}

                <!-- Page Content -->
                @yield('admin-content')
            </main>
        </div>
    </div>

    <!-- SweetAlert Components -->
    @include('components.sweetalert.sweetalert')
    @include('components.sweetalert.sweetalert-functions')
    @include('components.sweetalert.sweetalert-impersonate')
    @include('components.sweetalert.sweetalert-impersonate-functions')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @stack('scripts')
</body>

</html>
