@extends('layouts.admin')

@section('admin-title', __('Posts Management'))

@section('admin-content')
    <div class="space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-newspaper mr-3 text-primary-600"></i>
                        Posts Management
                    </h1>
                    <p class="text-gray-600 mt-1">Manage and moderate all posts on the platform</p>
                </div>

                <!-- Search Form -->
                <form action="{{ route('admin.posts.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="{{ __('Search posts...') }}"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                    </div>
                    <button type="submit"
                        class="bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i>
                        Search
                    </button>
                    @if (request()->has('search'))
                        <a href="{{ route('admin.posts.index') }}"
                            class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i>
                            Clear
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Bulk Actions -->
        @if ($posts->count() > 0)
            <div class="bg-white rounded-2xl shadow-md p-4 border border-gray-200">
                <form id="bulk-action-form" action="{{ route('admin.posts.bulk-action') }}" method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="action" id="bulk-action-value">

                    <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                        <!-- Action Dropdown -->
                        <div class="relative flex-1 sm:flex-initial">
                            <select id="bulk-action-select"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                                <option value="">{{ __('Bulk Actions') }}</option>
                                <option value="delete">{{ __('Delete Selected') }}</option>
                                <option value="public">{{ __('Make Public') }}</option>
                                <option value="private">{{ __('Make Private') }}</option>
                            </select>
                        </div>

                        <!-- Apply Button -->
                        <button type="button" id="bulk-action-btn"
                            class="bg-primary-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-primary-600 flex items-center justify-center"
                            disabled>
                            <i class="fas fa-play mr-2"></i>
                            Apply
                        </button>

                        <!-- Selected Count -->
                        <span class="text-sm text-gray-600 flex items-center" id="selected-count">
                            <i class="fas fa-check-circle mr-2 text-gray-400"></i>
                            <span>0 {{ __('selected') }}</span>
                        </span>
                    </div>

                    <!-- Hidden checkboxes container (tidak digunakan, hanya untuk debugging) -->
                    <div id="selected-posts-container" style="display: none;"></div>
                </form>
            </div>
        @endif

        <!-- Posts Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left" style="width: 50px;">
                                <input type="checkbox" id="select-all"
                                    class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Post Content
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Author
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Engagement
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Date
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($posts as $post)
                            <tr class="hover:bg-gray-50 transition-colors duration-200 group"
                                data-post-id="{{ $post->id }}">
                                <!-- Checkbox -->
                                <td class="px-6 py-4">
                                    <input type="checkbox" name="posts[]" value="{{ $post->id }}"
                                        class="post-checkbox w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                </td>

                                <!-- Post Content -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-4">
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}" alt="Post image"
                                                class="w-full sm:w-20 h-20 rounded-xl object-cover flex-shrink-0 border border-gray-200">
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p
                                                class="text-sm font-medium text-gray-900 line-clamp-2 leading-relaxed break-words">
                                                {{ $post->content ? Str::limit($post->content, 120) : __('No content') }}
                                            </p>
                                            <div class="flex items-center mt-2 text-xs text-gray-500">
                                                <i class="fas fa-hashtag mr-1 text-xs"></i>
                                                <span>ID: {{ $post->id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Author -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3 min-w-0">
                                        <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                                            class="w-10 h-10 rounded-full border-2 border-primary-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <div class="flex items-center space-x-1.5">
                                                <span
                                                    class="text-sm font-semibold text-gray-900 truncate">{{ $post->user->name }}</span>
                                                @if ($post->user->email_verified_at)
                                                    <span class="text-sky-500" title="Verified User">
                                                        <i class="fas fa-circle-check text-xs"></i>
                                                    </span>
                                                @endif
                                                @if ($post->user->isSuperAdmin())
                                                    <span class="text-purple-600" title="Super Administrator">
                                                        <i class="fas fa-crown text-xs"></i>
                                                    </span>
                                                @elseif ($post->user->isAdmin())
                                                    <span class="text-blue-600" title="Administrator">
                                                        <i class="fas fa-user-shield text-xs"></i>
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 truncate">{{ '@' . $post->user->username }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Engagement -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3 text-sm">
                                        <span
                                            class="flex items-center px-2 py-1 bg-red-50 text-red-600 rounded-full hover:scale-105 hover:shadow transition-transform duration-200 cursor-pointer"
                                            title="Likes">
                                            <i class="fas fa-heart mr-1.5"></i>
                                            {{ $post->likes_count ? ($post->likes_count >= 1000 ? number_format($post->likes_count / 1000, 1) . 'K' : $post->likes_count) : 0 }}
                                        </span>
                                        <span
                                            class="flex items-center px-2 py-1 bg-blue-50 text-blue-600 rounded-full hover:scale-105 hover:shadow transition-transform duration-200 cursor-pointer"
                                            title="Comments">
                                            <i class="fas fa-comment mr-1.5"></i>
                                            {{ $post->comments_count ? ($post->comments_count >= 1000 ? number_format($post->comments_count / 1000, 1) . 'K' : $post->comments_count) : 0 }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border
                                        {{ $post->is_public
                                            ? 'bg-green-100 text-green-800 border-green-200 hover:scale-105 hover:shadow transition-transform duration-200'
                                            : 'bg-blue-100 text-blue-800 border-blue-200 hover:scale-105 hover:shadow transition-transform duration-200' }}">
                                        <i
                                            class="fas {{ $post->is_public ? 'fa-eye mr-1.5' : 'fa-eye-slash mr-1.5' }} text-xs"></i>
                                        {{ $post->is_public ? 'Public' : 'Private' }}
                                    </span>
                                </td>

                                <!-- Date -->
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $post->created_at->format('M j, Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500 flex items-center">
                                        <i class="far fa-clock mr-1 text-xs"></i>
                                        {{ $post->created_at->format('H:i') }}
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('admin.posts.show', $post) }}"
                                            class="flex items-center justify-center text-blue-600 hover:text-blue-700 p-2 rounded-lg hover:bg-blue-50 hover:scale-105 transition-transform duration-200"
                                            title="View Details">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center justify-center text-red-600 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 hover:scale-105 transition-transform duration-200"
                                                onclick="return confirm('{{ __('Are you sure you want to delete this post?') }}')"
                                                title="Delete Post">
                                                <i class="fas fa-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-newspaper text-gray-400 text-3xl"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-700 mb-2">No posts found</h3>
                                        <p class="text-gray-500 max-w-sm text-center">
                                            {{ request('search') ? 'Try adjusting your search criteria.' : 'When users create posts, they will appear here.' }}
                                        </p>
                                        @if (request('search'))
                                            <a href="{{ route('admin.posts.index') }}"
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
            @if ($posts->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }}
                            results
                        </div>
                        <div class="flex space-x-2">
                            {{ $posts->links('components.pagination') }}
                        </div>
                    </div>
                </div>
            @endif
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
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.post-checkbox');
            const bulkActionBtn = document.getElementById('bulk-action-btn');
            const selectedCount = document.getElementById('selected-count');
            const bulkActionForm = document.getElementById('bulk-action-form');
            const bulkActionSelect = document.getElementById('bulk-action-select');
            const bulkActionValue = document.getElementById('bulk-action-value');

            // Array untuk menyimpan post yang dipilih
            let selectedPosts = [];

            // Update selected count
            function updateSelectedCount() {
                selectedPosts = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);

                const count = selectedPosts.length;

                // Update tampilan count
                selectedCount.innerHTML = `
                    <i class="fas fa-check-circle mr-2 ${count > 0 ? 'text-primary-600' : 'text-gray-400'}"></i>
                    <span>${count} ${count === 1 ? 'post' : 'posts'} selected</span>
                `;

                // Update button state
                const isActionSelected = bulkActionSelect.value !== '';
                bulkActionBtn.disabled = count === 0 || !isActionSelected;

                // Update select all checkbox state
                selectAll.checked = count > 0 && count === checkboxes.length;
                selectAll.indeterminate = count > 0 && count < checkboxes.length;
            }

            // Select all functionality
            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                checkboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelectedCount();
            });

            // Individual checkbox functionality
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });

            // Action select change
            bulkActionSelect.addEventListener('change', function() {
                updateSelectedCount();
            });

            // Bulk action button click handler
            bulkActionBtn.addEventListener('click', function() {
                const action = bulkActionSelect.value;
                const count = selectedPosts.length;

                if (count === 0) {
                    alert('Please select at least one post.');
                    return;
                }

                if (!action) {
                    alert('Please choose an action.');
                    return;
                }

                // Konfirmasi berdasarkan action
                const actionMessages = {
                    'delete': `Are you sure you want to delete ${count} selected post(s)? This action cannot be undone.`,
                    'public': `Are you sure you want to make ${count} post(s) public?`,
                    'private': `Are you sure you want to make ${count} post(s) private?`
                };

                const message = actionMessages[action];

                if (confirm(message)) {
                    // Set action value di hidden input
                    bulkActionValue.value = action;

                    // Buat hidden inputs untuk setiap post yang dipilih
                    const container = document.getElementById('selected-posts-container');
                    container.innerHTML = '';

                    selectedPosts.forEach(postId => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'posts[]';
                        input.value = postId;
                        container.appendChild(input);
                    });

                    // Submit form
                    bulkActionForm.submit();
                }
            });

            // Initialize
            updateSelectedCount();
        });
    </script>
@endpush
