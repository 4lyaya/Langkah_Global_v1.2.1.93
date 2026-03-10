<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LangkahGlobal - {{ $title ?? __('Social Blog Platform') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ---------- Desktop ---------- */
        @media (min-width: 768px) {
            .nav-desktop-left {
                justify-self: flex-start;
            }

            .nav-desktop-center {
                justify-self: center;
            }

            .nav-desktop-right {
                justify-self: flex-end;
            }
        }

        /* ---------- Mobile Bottom Nav (Floating) ---------- */
        @media (max-width: 767px) {
            .mobile-bottom-nav {
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                width: 92%;
                max-width: 420px;
                height: 60px;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(12px);
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
                display: flex;
                align-items: center;
                justify-content: space-around;
                z-index: 50;
            }

            .mobile-bottom-nav a {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 10px;
                color: #6b7280;
                transition: all 0.25s ease;
                position: relative;
            }

            .mobile-bottom-nav a.active {
                color: #2563eb;
                transform: translateY(-2px);
            }

            .mobile-bottom-nav a:hover {
                color: #2563eb;
            }

            .mobile-bottom-nav i {
                font-size: 18px;
                margin-bottom: 2px;
            }

            .mobile-bottom-nav .notif-badge {
                position: absolute;
                top: -4px;
                right: 28%;
                background: #ef4444;
                color: #fff;
                font-size: 9px;
                border-radius: 9999px;
                padding: 2px 4px;
            }

            /* beri padding-bottom agar konten tidak tertutup */
            body {
                padding-bottom: 80px;
            }
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter antialiased bg-gradient-to-br from-primary-50 to-primary-100 text-gray-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg sticky top-0 z-40" x-data="{ mobileMenuOpen: false }">

            <!-- DESKTOP NAV -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 hidden md:block">
                <div class="flex items-center justify-between h-16">

                    <!-- LEFT: Logo -->
                    <div class="nav-desktop-left">
                        <a href="{{ route('timeline') }}" class="flex items-center">
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-globe text-white text-lg"></i>
                            </div>
                            <span class="text-2xl font-bold text-primary-600">LangkahGlobal</span>
                        </a>
                    </div>

                    <!-- CENTER: Menu Utama — dipaksa ke tengah halaman -->
                    <div
                        class="nav-desktop-center flex items-center space-x-6 absolute left-1/2 transform -translate-x-1/2">
                        <a href="{{ route('timeline') }}"
                            class="font-medium flex items-center {{ request()->routeIs('timeline') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                        <a href="{{ route('search.index') }}"
                            class="font-medium flex items-center {{ request()->routeIs('search.index') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">
                            <i class="fas fa-search mr-2"></i>Search
                        </a>
                    </div>

                    <!-- RIGHT: Notif + Impersonate + User -->
                    <div class="nav-desktop-right flex items-center space-x-3">
                        @auth
                            <!-- Stop Impersonate -->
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

                            <!-- Notifikasi -->
                            <div x-data="{ openNotif: false }" class="relative">
                                <button @click="openNotif = !openNotif"
                                    class="text-gray-600 hover:text-primary-600 transition-colors duration-200 relative">
                                    <i class="fas fa-bell text-lg"></i>
                                    @if (auth()->user()->unreadNotificationsCount() > 0)
                                        <span
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">
                                            {{ auth()->user()->unreadNotificationsCount() }}
                                        </span>
                                    @endif
                                </button>

                                <!-- Dropdown Notifikasi -->
                                <div x-show="openNotif" @click.away="openNotif = false"
                                    class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl overflow-hidden z-50 border border-gray-200">
                                    <div class="px-4 py-3 bg-primary-600 text-white">
                                        <h3 class="text-sm font-semibold"><i class="fas fa-bell mr-2"></i>Notifications</h3>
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
                                    <div class="px-4 py-2 border-t border-gray-200 bg-gray-50">
                                        <a href="{{ route('notifications.index') }}"
                                            class="text-sm text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200">
                                            View all notifications
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- User Menu -->
                            <div x-data="{ openUser: false }" class="relative">
                                <button @click="openUser = !openUser"
                                    class="flex items-center space-x-2 rounded-full hover:bg-gray-50 px-3 py-2">
                                    <img class="h-8 w-8 rounded-full border-2 border-primary-200"
                                        src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                                    <span
                                        class="text-gray-700 font-medium hidden lg:inline">{{ auth()->user()->name }}</span>
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </button>

                                <div x-show="openUser" @click.away="openUser = false"
                                    class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg py-2 z-50 border border-gray-200">
                                    <a href="{{ route('profile.show', auth()->user()) }}"
                                        class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                        <i class="fas fa-user mr-3 text-primary-600"></i>Profile
                                    </a>
                                    <a href="{{ route('profile.edit') }}"
                                        class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                        <i class="fas fa-cog mr-3 text-primary-600"></i>Settings
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                            <i class="fas fa-shield-alt mr-3 text-primary-600"></i>Admin Panel
                                        </a>
                                    @endif
                                    <div class="border-t border-gray-200 my-2"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200">
                                            <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Guest -->
                            <a href="{{ route('login') }}"
                                class="text-gray-600 hover:text-primary-600 font-medium transition-colors duration-200">
                                Login
                            </a>
                            <a href="{{ route('register') }}"
                                class="bg-primary-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-all duration-200">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- MOBILE NAV -->
            <div class="md:hidden px-4 py-3 flex items-center justify-between">
                <a href="{{ route('timeline') }}" class="text-xl font-bold text-primary-600">LangkahGlobal</a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div x-show="mobileMenuOpen" class="md:hidden bg-white border-t">
                @if (!request()->routeIs('profile.show'))
                    <div class="md:hidden px-4 py-3 flex items-center justify-between">
                        <a href="{{ route('timeline') }}"
                            class="text-xl font-bold text-primary-600">LangkahGlobal</a>
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 p-2">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>

                    <div x-show="mobileMenuOpen" class="md:hidden bg-white border-t">
                        <div class="px-4 py-3 space-y-3 text-sm">
                            @auth
                                <a href="{{ route('timeline') }}"
                                    class="block text-gray-700 hover:text-primary-600">Home</a>
                                <a href="{{ route('notifications.index') }}"
                                    class="block text-gray-700 hover:text-primary-600">Notifications</a>
                                <a href="{{ route('profile.show', auth()->user()) }}"
                                    class="block text-gray-700 hover:text-primary-600">Profile</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block text-gray-700 hover:text-primary-600">Admin Panel</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left text-red-600 hover:text-red-700">Logout</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                    class="block text-gray-700 hover:text-primary-600">Login</a>
                                <a href="{{ route('register') }}"
                                    class="block text-gray-700 hover:text-primary-600">Register</a>
                            @endauth
                        </div>
                    </div>
                @endif
            </div>
        </nav>

        <!-- MOBILE BOTTOM NAV (FLOATING) -->
        <div class="mobile-bottom-nav md:hidden">
            <a href="{{ route('timeline') }}" class="{{ request()->routeIs('timeline') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            @auth
                <a href="{{ route('search.index') }}" class="{{ request()->routeIs('search.index') ? 'active' : '' }}">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </a>

                <a href="{{ route('profile.show', auth()->user()) }}"
                    class="{{ request()->routeIs('profile.show') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
                <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">
                    <i class="fas fa-user-plus"></i>
                    <span>Register</span>
                </a>
            @endauth
        </div>

        <!-- Page Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>
    </div>

    <!-- SweetAlert Components -->
    @include('components.sweetalert.sweetalert')
    @include('components.sweetalert.sweetalert-functions')
    @include('components.sweetalert.sweetalert-impersonate')
    @include('components.sweetalert.sweetalert-impersonate-functions')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>

</html>
