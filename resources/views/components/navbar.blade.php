<!-- Navigation -->
<nav class="bg-white shadow-lg" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('timeline') }}" class="flex-shrink-0 flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-globe text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold text-primary-600">LangkahGlobal</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-6">
                @auth
                    <!-- Navigation Links -->
                    <a href="{{ route('timeline') }}"
                        class="text-gray-600 hover:text-primary-600 font-medium transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>

                    <!-- Notifications -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="text-gray-600 hover:text-primary-600 transition-colors duration-200 relative">
                            <i class="fas fa-bell text-lg"></i>
                            @if (auth()->user()->unreadNotificationsCount() > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center">
                                    {{ auth()->user()->unreadNotificationsCount() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl overflow-hidden z-50 border border-gray-200">
                            <div class="px-4 py-3 bg-primary-600 text-white">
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
                            <div class="px-4 py-2 border-t border-gray-200 bg-gray-50">
                                <a href="{{ route('notifications.index') }}"
                                    class="text-sm text-primary-600 hover:text-primary-500 font-medium transition-colors duration-200">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center space-x-3 text-sm rounded-full focus:outline-none transition-all duration-200 hover:bg-gray-50 px-3 py-2">
                            <img class="h-8 w-8 rounded-full border-2 border-primary-200"
                                src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                            <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </button>

                        <div x-show="open" @click.away="open = false"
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
                    <!-- Guest Menu -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}"
                            class="text-gray-600 hover:text-primary-600 font-medium transition-colors duration-200">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md">
                            Get Started
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="text-gray-600 hover:text-primary-600 transition-colors duration-200 p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" class="md:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-4 space-y-4">
            @auth
                <a href="{{ route('timeline') }}"
                    class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                    <i class="fas fa-home mr-3 w-5"></i>Home
                </a>
                <a href="{{ route('notifications.index') }}"
                    class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                    <i class="fas fa-bell mr-3 w-5"></i>Notifications
                    @if (auth()->user()->unreadNotificationsCount() > 0)
                        <span class="ml-auto bg-red-500 text-white rounded-full text-xs px-2 py-1">
                            {{ auth()->user()->unreadNotificationsCount() }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('profile.show', auth()->user()) }}"
                    class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                    <i class="fas fa-user mr-3 w-5"></i>Profile
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                        <i class="fas fa-shield-alt mr-3 w-5"></i>Admin Panel
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center w-full text-left text-red-600 hover:text-red-700 font-medium transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-3 w-5"></i>Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                    <i class="fas fa-sign-in-alt mr-3 w-5"></i>Login
                </a>
                <a href="{{ route('register') }}"
                    class="flex items-center text-gray-700 hover:text-primary-600 font-medium transition-colors duration-200">
                    <i class="fas fa-user-plus mr-3 w-5"></i>Register
                </a>
            @endauth
        </div>
    </div>
</nav> baut agar navbar nya bisa ada yang di pojok kiri, tengah, sama kanan untuk desktop. tapi untuk mobile navbar nya
di buat dibawah
