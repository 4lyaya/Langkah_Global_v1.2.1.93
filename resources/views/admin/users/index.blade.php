@extends('layouts.admin')

@section('admin-title', __('Users Management'))

@section('admin-content')
    <div class="space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-users mr-3 text-primary-600"></i>
                        Users Management
                    </h1>
                    <p class="text-gray-600 mt-1">Manage all users on the platform</p>
                </div>

                <!-- Search Form -->
                <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="{{ __('Search users...') }}"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                    </div>
                    <button type="submit"
                        class="bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i>
                        Search
                    </button>
                    @if (request()->has('search'))
                        <a href="{{ route('admin.users.index') }}"
                            class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i>
                            Clear
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-primary-600">{{ $totalUsers }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-users mr-2 text-primary-500"></i>
                    Total Users
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-green-600">{{ $activeUsers }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-user-check mr-2 text-green-500"></i>
                    Active Users
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $adminCount }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-user-shield mr-2 text-blue-500"></i>
                    Admins
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-purple-600">{{ $privateAccounts }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-eye-slash mr-2 text-purple-500"></i>
                    Private Accounts
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                User Profile
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Contact Info
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Statistics
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Account Status
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Registration
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pagedUsers as $user)
                            <tr class="hover:bg-gray-50 transition-colors duration-200 group">
                                <!-- User Information -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                            class="w-12 h-12 rounded-full border-2 border-primary-200">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <h4 class="text-sm font-semibold text-gray-900 truncate">
                                                    {{ $user->name }}
                                                </h4>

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

                                            <p class="text-sm text-gray-600 truncate">{{ '@' . $user->username }}</p>
                                            <p class="text-xs text-gray-500 flex items-center">
                                                <i class="fas fa-hashtag mr-1 text-xs"></i>
                                                ID: #{{ $user->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Contact Information -->
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center text-sm font-medium text-gray-900">
                                            <i class="fas fa-envelope text-gray-400 mr-2 text-xs"></i>
                                            <span>{{ $user->email }}</span>
                                        </div>
                                        <div class="flex items-center text-xs text-gray-600">
                                            <i class="fas fa-phone text-gray-400 mr-2 text-xs"></i>
                                            <span>{{ $user->phone ?: 'Not provided' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Stats -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-2 text-xs text-gray-700">
                                        <div class="grid grid-cols-3 gap-3">
                                            <div
                                                class="flex items-center space-x-1 hover:text-blue-600 transition-colors duration-200">
                                                <i class="fas fa-newspaper text-blue-500"></i>
                                                <span>{{ $user->posts_count }} posts</span>
                                            </div>
                                            <div
                                                class="flex items-center space-x-1 hover:text-green-600 transition-colors duration-200">
                                                <i class="fas fa-users text-green-500"></i>
                                                <span>{{ $user->followers_count }} followers</span>
                                            </div>
                                            <div
                                                class="flex items-center space-x-1 hover:text-purple-600 transition-colors duration-200">
                                                <i class="fas fa-user-plus text-purple-500"></i>
                                                <span>{{ $user->following_count }} following</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-2 text-xs font-medium">

                                        {{-- Private / Public --}}
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full border
                                            {{ $user->is_private
                                                ? 'bg-blue-50 text-blue-700 border-blue-200'
                                                : 'bg-green-50 text-green-700 border-green-200' }}">
                                            <i
                                                class="fas {{ $user->is_private ? 'fa-eye-slash' : 'fa-eye' }} mr-1.5 text-xs"></i>
                                            {{ $user->is_private ? 'Private' : 'Public' }}
                                        </span>

                                        {{-- Verified / Unverified --}}
                                        @if ($user->email_verified_at)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 text-green-700 border border-green-200">
                                                <i class="fas fa-check-circle mr-1.5 text-xs"></i>
                                                Verified
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">
                                                <i class="fas fa-exclamation-triangle mr-1.5 text-xs"></i>
                                                Unverified
                                            </span>
                                        @endif

                                    </div>
                                </td>

                                <!-- Joined Date -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-1 text-gray-900">
                                        {{-- Exact Date --}}
                                        <span class="text-sm font-medium">{{ $user->created_at->format('M j, Y') }}</span>

                                        {{-- Relative Time --}}
                                        <span class="flex items-center text-xs text-gray-500">
                                            <i class="far fa-clock mr-1 text-xs"></i>
                                            {{ $user->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-1">

                                        {{-- View Profile --}}
                                        <a href="{{ route('admin.users.show', $user) }}"
                                            class="text-primary-600 hover:text-primary-700 p-2 rounded-lg hover:bg-primary-50 transition-colors duration-200"
                                            title="View Profile">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>

                                        {{-- Edit User --}}
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="text-blue-600 hover:text-blue-700 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200"
                                            title="Edit User">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>

                                        {{-- Delete User --}}
                                        @if (!$user->isAdmin())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors duration-200"
                                                    onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                                                    title="Delete User">
                                                    <i class="fas fa-trash text-sm"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 cursor-not-allowed p-2"
                                                title="Cannot delete admin users">
                                                <i class="fas fa-ban text-sm"></i>
                                            </span>
                                        @endif

                                        {{-- Impersonate User --}}
                                        @if (auth()->user()->isSuperAdmin() && !$user->is(auth()->user()))
                                            <form action="{{ route('admin.users.impersonate', $user) }}" method="POST"
                                                class="inline impersonate-form" data-user-name="{{ $user->name }}"
                                                data-user-username="{{ $user->username }}"
                                                data-user-email="{{ $user->email }}"
                                                data-user-photo="{{ $user->profile_photo_url }}">
                                                @csrf
                                                <button type="submit"
                                                    class="text-purple-600 hover:text-purple-700 p-2 rounded-lg hover:bg-purple-50 transition-colors duration-200"
                                                    title="Impersonate User">
                                                    <i class="fas fa-user-secret text-sm"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-users text-gray-400 text-3xl"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-700 mb-2">No users found</h3>
                                        <p class="text-gray-500 max-w-sm text-center">
                                            {{ request('search') ? 'Try adjusting your search criteria.' : 'When users register, they will appear here.' }}
                                        </p>
                                        @if (request('search'))
                                            <a href="{{ route('admin.users.index') }}"
                                                class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700 transition-colors duration-200">
                                                <i class="fas fa-times mr-2"></i>
                                                Clear Search
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($pagedUsers->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Showing {{ $pagedUsers->firstItem() }} to {{ $pagedUsers->lastItem() }} of
                            {{ $pagedUsers->total() }} pagedUsers
                        </div>
                        <div class="flex space-x-2">
                            {{ $pagedUsers->links('components.pagination') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
            // Search functionality with debounce
            const searchInput = document.querySelector('input[name="search"]');
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 2 || this.value.length === 0) {
                        this.form.submit();
                    }
                }, 800);
            });

            // Confirm before impersonating
            const stopImpersonateButtons = document.querySelectorAll('[data-stop-impersonate]');
            stopImpersonateButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        icon: 'question',
                        title: 'Stop Impersonating?',
                        html: `
                            <div class="text-center">
                                <div class="mb-4">
                                    <i class="fas fa-user-shield text-3xl text-blue-500"></i>
                                </div>
                                <p class="text-gray-600">Are you sure you want to stop impersonating and return to your admin account?</p>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Stop Impersonating',
                        cancelButtonText: 'Continue Impersonating',
                        confirmButtonColor: '#3b82f6',
                        cancelButtonColor: '#6b7280',
                        reverseButtons: true,
                        background: '#ffffff',
                        customClass: {
                            popup: 'sweetalert-popup',
                            title: 'sweetalert-title',
                            htmlContainer: 'sweetalert-html-container',
                            confirmButton: 'sweetalert-confirm-btn',
                            cancelButton: 'sweetalert-cancel-btn'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Find the form and submit it
                            const form = this.closest('form');
                            if (form) {
                                form.submit();
                            } else {
                                // Fallback: redirect to stop route
                                window.location.href =
                                    '{{ route('admin.impersonate.stop') }}';
                            }
                        }
                    });
                });
            });

            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-1px)';
                    this.style.boxShadow =
                        '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });
        });
    </script>
@endpush
