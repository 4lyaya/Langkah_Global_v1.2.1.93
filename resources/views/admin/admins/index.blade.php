@extends('layouts.admin')

@section('admin-title', __('Admins Management'))

@section('admin-content')
    <div class="space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-shield mr-3 text-primary-600"></i>
                        Admins Management
                    </h1>
                    <p class="text-gray-600 mt-1">Manage administrator accounts and permissions</p>
                </div>

                @if (auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.admins.create') }}"
                        class="bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i>
                        Add Admin
                    </a>
                @endif
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-primary-600">{{ $admins->total() }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-users mr-2 text-primary-500"></i>
                    Total Admins
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-purple-600">{{ $superAdminsCount }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-crown mr-2 text-purple-500"></i>
                    Super Admins
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $regularAdminsCount }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-user-shield mr-2 text-blue-500"></i>
                    Regular Admins
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-green-600">{{ $activeAdminsCount }}</div>
                <div class="text-sm text-gray-600 mt-2 flex items-center justify-center">
                    <i class="fas fa-user-check mr-2 text-green-500"></i>
                    Active Admins
                </div>
            </div>
        </div>

        <!-- Admins Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                No
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Admin Profile
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Role & Permissions
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Added Date
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($admins as $admin)
                            <tr class="hover:bg-gray-50 transition-colors duration-200 group">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration + $admins->firstItem() - 1 }}
                                </td>
                                <!-- Admin Information -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $admin->user->profile_photo_url }}" alt="{{ $admin->user->name }}"
                                            class="w-12 h-12 rounded-full border-2 border-primary-200">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <h4 class="text-sm font-semibold text-gray-900 truncate">
                                                    {{ $admin->user->name }}
                                                    @if ($admin->user->is(auth()->user()))
                                                        <span class="text-xs text-primary-600 ml-2">(You)</span>
                                                    @endif
                                                </h4>

                                                {{-- Role Icon: Super Admin vs Admin --}}
                                                @if ($admin->role === 'super_admin')
                                                    <span class="text-purple-600" title="Super Administrator">
                                                        <i class="fas fa-crown text-sm"></i>
                                                    </span>
                                                @else
                                                    <span class="text-blue-600" title="Administrator">
                                                        <i class="fas fa-user-shield text-sm"></i>
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-sm text-gray-600 truncate">{{ '@' . $admin->user->username }}
                                            </p>
                                            <p class="text-xs text-gray-500 flex items-center">
                                                <i class="fas fa-envelope mr-1 text-xs"></i>
                                                {{ $admin->user->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Role & Permissions -->
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        <!-- Role Badge -->
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                            {{ $admin->role === 'super_admin'
                                                ? 'bg-purple-100 text-purple-800 border border-purple-200'
                                                : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                            <i
                                                class="fas {{ $admin->role === 'super_admin' ? 'fa-crown' : 'fa-user-shield' }} mr-1.5 text-xs"></i>
                                            {{ $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                                        </span>

                                        <!-- Permissions -->
                                        <div class="flex flex-wrap gap-1">
                                            @if ($admin->role === 'super_admin')
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full bg-purple-50 text-purple-700 text-xs border border-purple-200">
                                                    Full Access
                                                </span>
                                            @else
                                                @foreach ($admin->permissions && is_string($admin->permissions) ? json_decode($admin->permissions, true) : $admin->permissions ?? [] as $permission)
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 bg-primary-100 text-primary-800 text-xs font-medium rounded-full">
                                                        {{ $permission }}
                                                    </span>
                                                @endforeach
                                                @if (empty($admin->permissions))
                                                    <span class="text-gray-400 text-xs">No permissions</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold border border-green-200">
                                        <i class="fas fa-check-circle mr-1.5 text-xs"></i>
                                        Active
                                    </span>
                                </td>

                                <!-- Added Date -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-1 text-gray-900">
                                        <span class="text-sm font-medium">{{ $admin->created_at->format('M j, Y') }}</span>
                                        <span class="flex items-center text-xs text-gray-500">
                                            <i class="far fa-clock mr-1 text-xs"></i>
                                            {{ $admin->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-1">
                                        {{-- Edit & Delete --}}
                                        @if (auth()->user()->isSuperAdmin())
                                            <a href="{{ route('admin.admins.edit', $admin->id) }}"
                                                class="text-blue-600 hover:text-blue-700 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200"
                                                title="Edit Admin">
                                                <i class="fas fa-edit text-sm"></i>
                                            </a>

                                            @if (!$admin->user->is(auth()->user()) && $admin->role !== 'super_admin')
                                                <form action="{{ route('admin.admins.delete', $admin) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors duration-200"
                                                        onclick="return confirm('Are you sure you want to remove admin privileges?')"
                                                        title="Remove Admin">
                                                        <i class="fas fa-trash text-sm"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 cursor-not-allowed p-2"
                                                    title="Cannot remove your own admin access or super admin">
                                                    <i class="fas fa-ban text-sm"></i>
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-gray-400 cursor-not-allowed p-2"
                                                title="Only super admins can manage admins">
                                                <i class="fas fa-lock text-sm"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-user-shield text-gray-400 text-3xl"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-700 mb-2">No administrators found</h3>
                                        <p class="text-gray-500 max-w-sm text-center">
                                            Add new administrators to manage the platform.
                                        </p>
                                        @if (auth()->user()->isSuperAdmin())
                                            <button @click="open = true"
                                                class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700 transition-colors duration-200">
                                                <i class="fas fa-plus mr-2"></i>
                                                Add First Admin
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($admins->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Showing {{ $admins->firstItem() }} to {{ $admins->lastItem() }} of {{ $admins->total() }}
                            admins
                        </div>
                        <div class="flex space-x-2">
                            {{ $admins->links('components.pagination') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Add Admin Modal -->
    @if (auth()->user()->isSuperAdmin())
        <div x-data="{
            open: false,
            errors: {},
            role: 'admin'
        }" x-show="open" x-cloak
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Add New Administrator</h3>
                </div>

                <form action="{{ route('admin.admins.create') }}" method="POST" class="p-6">
                    @csrf

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <div class="flex items-center text-red-700 mb-2">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <strong>Please fix the following errors:</strong>
                            </div>
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Select User *
                        </label>
                        <select name="user_id" id="user_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                            <option value="">Choose a user</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->username }}) - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            Role *
                        </label>
                        <select name="role" id="role" x-model="role" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>

                    <div class="mb-4" x-show="role !== 'super_admin'">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Permissions
                        </label>
                        <div class="space-y-2">
                            @foreach (['manage_users', 'manage_posts', 'manage_comments', 'manage_settings'] as $permission)
                                <div class="flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                        {{ in_array($permission, old('permissions', [])) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <label class="ml-3 text-sm text-gray-700">
                                        {{ ucfirst(str_replace('_', ' ', $permission)) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="open = false; errors = {};"
                            class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5">
                            Add Administrator
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Edit Admin Modal -->
    @if (auth()->user()->isSuperAdmin())
        <div x-data="{
            open: false,
            editingAdmin: null,
            currentRole: 'admin',
            currentPermissions: [],
            errors: {}
        }" x-show="open" x-cloak
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Edit Administrator</h3>
                </div>

                <form :action="'{{ url('admin/admins') }}/' + editingAdmin" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <div class="flex items-center text-red-700 mb-2">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <strong>Please fix the following errors:</strong>
                            </div>
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-2">
                            Role *
                        </label>
                        <select name="role" id="edit_role" x-model="currentRole" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>

                    <div class="mb-4" x-show="currentRole !== 'super_admin'">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Permissions
                        </label>
                        <div class="space-y-2">
                            @foreach (['manage_users', 'manage_posts', 'manage_comments', 'manage_settings'] as $permission)
                                <div class="flex items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                        x-bind:checked="currentPermissions.includes('{{ $permission }}')"
                                        class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <label class="ml-3 text-sm text-gray-700">
                                        {{ ucfirst(str_replace('_', ' ', $permission)) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="open = false; errors = {};"
                            class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5">
                            Update Administrator
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Open edit modal function
            window.openEditModal = function(adminId, role, permissions) {
                const editModal = document.querySelector('[x-data*="editingAdmin"]').__x.$data;
                editModal.editingAdmin = adminId;
                editModal.currentRole = role;
                editModal.currentPermissions = permissions || [];
                editModal.open = true;
            };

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

            // Toggle permissions section based on role selection in add modal
            const roleSelect = document.getElementById('role');
            if (roleSelect) {
                roleSelect.addEventListener('change', function() {
                    // This is handled by Alpine.js x-show
                });
            }
        });
    </script>
@endpush
