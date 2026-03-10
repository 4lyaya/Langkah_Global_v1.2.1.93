@extends('layouts.admin')

@section('admin-title', __('Post Details') . ' - #' . $post->id)

@section('admin-content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-newspaper text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Post Details</h1>
                        <div class="flex flex-wrap items-center gap-2 mt-1">
                            <span class="text-sm text-gray-600">Post ID: <strong>#{{ $post->id }}</strong></span>
                            <span class="text-gray-400">•</span>
                            <span class="text-sm text-gray-600">Created {{ $post->created_at->diffForHumans() }}</span>
                            <span class="text-gray-400">•</span>
                            <span class="text-sm">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border 
                                    {{ $post->is_public
                                        ? 'bg-green-100 text-green-800 border-green-200'
                                        : 'bg-blue-100 text-blue-800 border-blue-200' }}">
                                    <i class="fas {{ $post->is_public ? 'fa-eye mr-1' : 'fa-eye-slash mr-1' }} text-xs"></i>
                                    {{ $post->is_public ? 'Public' : 'Private' }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.posts.index') }}"
                        class="flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Posts
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Post Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Post Content Card -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Author Header -->
                    <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-blue-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                                    class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="font-semibold text-gray-900">{{ $post->user->name }}</h3>

                                        {{-- Verified Badge --}}
                                        @if ($post->user->email_verified_at)
                                            <span class="text-sky-500" title="Verified User">
                                                <i class="fas fa-circle-check text-sm"></i>
                                            </span>
                                        @endif

                                        {{-- Role Badge --}}
                                        @if ($post->user->isSuperAdmin())
                                            <span class="text-purple-600" title="Super Administrator">
                                                <i class="fas fa-crown text-sm"></i>
                                            </span>
                                        @elseif ($post->user->isAdmin())
                                            <span class="text-blue-600" title="Administrator">
                                                <i class="fas fa-user-shield text-sm"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600">{{ '@' . $post->user->username }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">
                                    {{ $post->created_at->format('M j, Y') }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $post->created_at->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post Content -->
                    <div class="p-6">
                        @if ($post->image)
                            <div class="mb-6">
                                <div class="rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post image"
                                        class="w-full h-64 lg:h-80 object-cover hover:scale-105 transition-transform duration-300 cursor-zoom-in"
                                        onclick="openImageModal('{{ asset('storage/' . $post->image) }}')">
                                </div>
                            </div>
                        @endif

                        <div class="prose max-w-none">
                            <p class="text-gray-800 text-lg leading-relaxed whitespace-pre-line">
                                {{ $post->content }}
                            </p>
                        </div>

                        <!-- Engagement Stats -->
                        <div class="flex items-center space-x-6 mt-6 pt-6 border-t border-gray-100">
                            <div class="flex items-center space-x-2 text-gray-600">
                                <i class="fas fa-heart text-red-500"></i>
                                <span class="font-medium">{{ $post->likes_count }} likes</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-600">
                                <i class="fas fa-comment text-blue-500"></i>
                                <span class="font-medium">{{ $post->comments_count }} comments</span>
                            </div>
                            <div class="flex-1"></div>
                            <button onclick="copyPostLink()"
                                class="flex items-center space-x-2 text-gray-600 hover:text-primary-600 transition-colors duration-200"
                                title="Copy post link">
                                <i class="fas fa-link"></i>
                                <span class="text-sm">Copy Link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-comments mr-2 text-primary-600"></i>
                                Comments
                                <span
                                    class="ml-2 bg-primary-100 text-primary-800 text-sm font-medium px-2.5 py-0.5 rounded-full">
                                    {{ $post->comments_count }}
                                </span>
                            </h3>
                            <div class="text-sm text-gray-500">
                                {{ $post->comments_count > 0 ? 'Latest first' : 'No comments yet' }}
                            </div>
                        </div>
                    </div>

                    @if ($post->comments_count > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach ($post->comments as $comment)
                                <div class="p-6 hover:bg-gray-50 transition-colors duration-200">
                                    <div class="flex items-start space-x-4">
                                        <img src="{{ $comment->user->profile_photo_url }}"
                                            alt="{{ $comment->user->name }}"
                                            class="w-10 h-10 rounded-full border-2 border-primary-200 flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center space-x-2">
                                                    <h4 class="font-semibold text-gray-900 text-sm">
                                                        {{ $comment->user->name }}
                                                    </h4>
                                                    @if ($comment->user->email_verified_at)
                                                        <span class="text-sky-500" title="Verified User">
                                                            <i class="fas fa-circle-check text-xs"></i>
                                                        </span>
                                                    @endif
                                                    <span class="text-xs text-gray-500">
                                                        {{ '@' . $comment->user->username }}
                                                    </span>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-xs text-gray-400">
                                                        {{ $comment->created_at->diffForHumans() }}
                                                    </span>
                                                    <form action="{{ route('admin.comments.destroy', $comment) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-gray-400 hover:text-red-600 p-1 rounded hover:bg-red-50 transition-colors duration-200"
                                                            onclick="return confirm('{{ __('Are you sure you want to delete this comment?') }}')"
                                                            title="Delete comment">
                                                            <i class="fas fa-trash text-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <p class="text-gray-700 text-sm mb-3 leading-relaxed">{{ $comment->content }}
                                            </p>

                                            @if ($comment->image)
                                                <div class="mb-3">
                                                    <img src="{{ asset('storage/' . $comment->image) }}"
                                                        alt="Comment image"
                                                        class="w-32 h-32 object-cover rounded-lg border border-gray-200 shadow-sm cursor-zoom-in hover:scale-105 transition-transform duration-200"
                                                        onclick="openImageModal('{{ asset('storage/' . $comment->image) }}')">
                                                </div>
                                            @endif

                                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                <span class="flex items-center space-x-1">
                                                    <i class="fas fa-heart text-red-400"></i>
                                                    <span>{{ $comment->likes_count }}</span>
                                                </span>
                                                @if ($comment->parent_id)
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs">
                                                        <i class="fas fa-reply mr-1"></i>
                                                        Reply
                                                    </span>
                                                @endif
                                                <span class="text-xs text-gray-400">
                                                    ID: {{ $comment->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-comment-slash text-gray-400 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">No comments yet</h4>
                            <p class="text-gray-500 mb-6">This post hasn't received any comments yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="space-y-6">
                <!-- Post Information -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-primary-600"></i>
                            Post Information
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-hashtag mr-2 text-primary-600"></i>
                                    Post ID
                                </span>
                                <span class="font-medium text-gray-900">#{{ $post->id }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-user mr-2 text-primary-600"></i>
                                    Author ID
                                </span>
                                <a href="{{ route('admin.users.show', $post->user) }}"
                                    class="font-medium text-primary-600 hover:text-primary-700 hover:underline">
                                    #{{ $post->user->id }}
                                </a>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-calendar-plus mr-2 text-primary-600"></i>
                                    Created
                                </span>
                                <span
                                    class="font-medium text-gray-900">{{ $post->created_at->format('M j, Y H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-calendar-check mr-2 text-primary-600"></i>
                                    Updated
                                </span>
                                <span
                                    class="font-medium text-gray-900">{{ $post->updated_at->format('M j, Y H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-image mr-2 text-primary-600"></i>
                                    Has Image
                                </span>
                                <span class="font-medium {{ $post->image ? 'text-green-600' : 'text-gray-600' }}">
                                    {{ $post->image ? 'Yes' : 'No' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 flex items-center">
                                    <i class="fas fa-text-height mr-2 text-primary-600"></i>
                                    Content Length
                                </span>
                                <span class="font-medium text-gray-900">{{ strlen($post->content) }} characters</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Overview -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                            Engagement Stats
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-4 bg-red-50 rounded-xl border border-red-100">
                                <div class="text-2xl font-bold text-red-600">{{ $post->likes_count }}</div>
                                <div class="text-sm text-gray-600 mt-1">Likes</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-heart mr-1"></i>
                                    Total likes
                                </div>
                            </div>
                            <div class="text-center p-4 bg-blue-50 rounded-xl border border-blue-100">
                                <div class="text-2xl font-bold text-blue-600">{{ $post->comments_count }}</div>
                                <div class="text-sm text-gray-600 mt-1">Comments</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-comment mr-1"></i>
                                    Total comments
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Avg. likes per hour:</span>
                                <span class="font-medium text-gray-900">
                                    {{ $post->created_at->diffInHours() > 0 ? number_format($post->likes_count / max($post->created_at->diffInHours(), 1), 2) : $post->likes_count }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Comments per like:</span>
                                <span class="font-medium text-gray-900">
                                    {{ $post->likes_count > 0 ? number_format($post->comments_count / $post->likes_count, 2) : 'N/A' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Post age:</span>
                                <span
                                    class="font-medium text-gray-900">{{ $post->created_at->diffForHumans(null, true) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-bolt mr-2 text-green-600"></i>
                            Quick Actions
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('posts.show', $post) }}" target="_blank"
                            class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200">
                                    <i class="fas fa-external-link-alt text-gray-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">View Public Post</div>
                                    <div class="text-xs text-gray-500">Open in new tab</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>

                        <form action="{{ route('admin.posts.update-visibility', $post) }}" method="POST"
                            class="w-full">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_public" value="{{ $post->is_public ? 0 : 1 }}">
                            <button type="submit"
                                class="w-full flex items-center justify-between px-4 py-3 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl transition-all duration-200 group">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200">
                                        <i
                                            class="fas {{ $post->is_public ? 'fa-eye-slash' : 'fa-eye' }} text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-blue-900">
                                            {{ $post->is_public ? 'Make Private' : 'Make Public' }}
                                        </div>
                                        <div class="text-xs text-blue-500">
                                            {{ $post->is_public ? 'Hide from public' : 'Make visible to all' }}
                                        </div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-blue-400"></i>
                            </button>
                        </form>

                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="w-full"
                            onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full flex items-center justify-between px-4 py-3 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-all duration-200 group">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200">
                                        <i class="fas fa-trash text-red-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-red-900">Delete Post</div>
                                        <div class="text-xs text-red-500">Permanently remove</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-red-400"></i>
                            </button>
                        </form>

                        <a href="{{ route('admin.users.show', $post->user) }}"
                            class="w-full flex items-center justify-between px-4 py-3 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200">
                                    <i class="fas fa-user text-purple-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-purple-900">View Author Profile</div>
                                    <div class="text-xs text-purple-500">{{ $post->user->name }}</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-purple-400"></i>
                        </a>
                    </div>
                </div>

                <!-- Post Metadata -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-orange-50 to-amber-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-database mr-2 text-orange-600"></i>
                            Technical Details
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Database ID:</span>
                                <code
                                    class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-800">{{ $post->id }}</code>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Model:</span>
                                <span class="font-medium text-gray-900">Post</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Created at:</span>
                                <span class="font-medium text-gray-900">{{ $post->created_at->toDateTimeString() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Updated at:</span>
                                <span class="font-medium text-gray-900">{{ $post->updated_at->toDateTimeString() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Image Path:</span>
                                <span class="font-medium text-gray-900 truncate ml-2">
                                    {{ $post->image ? Str::limit($post->image, 20) : 'N/A' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">URL Slug:</span>
                                <span class="font-medium text-gray-900">post/{{ $post->id }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-[100] hidden items-center justify-center p-4">
        <div class="relative max-w-4xl w-full">
            <button onclick="closeImageModal()"
                class="absolute -top-12 right-0 text-white hover:text-gray-300 p-2 transition-colors duration-200">
                <i class="fas fa-times text-2xl"></i>
            </button>
            <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
                <div class="p-4 bg-gray-900 flex items-center justify-between">
                    <div class="text-white font-medium flex items-center">
                        <i class="fas fa-image mr-2"></i>
                        Image Preview
                    </div>
                    <button onclick="downloadImage()"
                        class="text-white hover:text-gray-300 p-2 transition-colors duration-200" title="Download image">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
                <div class="p-4 max-h-[80vh] overflow-auto">
                    <img id="modalImage" src="" alt="Image preview" class="w-full h-auto rounded-lg shadow-lg">
                </div>
                <div class="p-4 bg-gray-50 border-t border-gray-200">
                    <div class="text-sm text-gray-600 text-center">
                        Click outside the image or press ESC to close
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentImageUrl = '';

        function openImageModal(imageUrl) {
            currentImageUrl = imageUrl;
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');

            modalImage.src = imageUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function downloadImage() {
            if (currentImageUrl) {
                const link = document.createElement('a');
                link.href = currentImageUrl;
                link.download = 'post-image-' + Date.now() + '.jpg';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }

        function copyPostLink() {
            const postUrl = '{{ route('posts.show', $post) }}';
            navigator.clipboard.writeText(postUrl)
                .then(() => {
                    // Show success message
                    const button = event.target.closest('button');
                    const originalHtml = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-check"></i> <span class="text-sm">Copied!</span>';
                    button.classList.remove('text-gray-600');
                    button.classList.add('text-green-600');

                    setTimeout(() => {
                        button.innerHTML = originalHtml;
                        button.classList.remove('text-green-600');
                        button.classList.add('text-gray-600');
                    }, 2000);
                })
                .catch(err => {
                    console.error('Failed to copy: ', err);
                    alert('Failed to copy link to clipboard');
                });
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

        // Close modal on background click
        document.addEventListener('click', function(e) {
            if (e.target.id === 'imageModal') {
                closeImageModal();
            }
        });

        // Prevent modal close when clicking on image
        document.getElementById('imageModal')?.addEventListener('click', function(e) {
            if (e.target.closest('.relative')) {
                e.stopPropagation();
            }
        });
    </script>

    <style>
        .cursor-zoom-in {
            cursor: zoom-in;
        }

        #imageModal {
            backdrop-filter: blur(4px);
        }

        .prose {
            max-width: none;
        }

        .prose p {
            margin-top: 0;
            margin-bottom: 1em;
        }

        .prose p:last-child {
            margin-bottom: 0;
        }

        .group:hover .group-hover\:bg-gray-200 {
            background-color: #e5e7eb;
        }

        .group:hover .group-hover\:bg-blue-200 {
            background-color: #bfdbfe;
        }

        .group:hover .group-hover\:bg-red-200 {
            background-color: #fecaca;
        }

        .group:hover .group-hover\:bg-purple-200 {
            background-color: #ddd6fe;
        }

        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }
    </style>
@endpush
