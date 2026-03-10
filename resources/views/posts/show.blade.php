@extends('layouts.app')

@section('title', __('Post by :name', ['name' => $post->user->name]))

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('timeline') }}"
                class="inline-flex items-center text-gray-600 hover:text-primary-600 font-medium transition-all duration-200 transform hover:-translate-x-1">
                <i class="fas fa-arrow-left mr-2"></i>
                Back
            </a>
        </div>

        <!-- Post Card -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6 transition-all duration-200 hover:shadow-lg">
            <!-- Post Header -->
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-start justify-between space-x-4">
                    {{-- Left: Profile Image + User Info --}}
                    <div class="flex items-center space-x-3 min-w-0">
                        {{-- Profile Image --}}
                        <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                            class="w-12 h-12 rounded-full border-2 border-primary-200 flex-shrink-0">

                        {{-- User Info --}}
                        <div class="min-w-0">
                            {{-- Name + Badges --}}
                            <h3
                                class="font-semibold text-gray-900 hover:text-primary-600 transition-colors duration-200 flex items-center space-x-1 truncate">
                                <a href="{{ route('profile.show', $post->user) }}"
                                    class="truncate">{{ $post->user->name }}</a>

                                @if ($post->user->email_verified_at)
                                    <span class="text-sky-500" title="Verified User">
                                        <i class="fas fa-circle-check text-xs"></i>
                                    </span>
                                @endif

                                @if ($post->user->isAdmin())
                                    <span class="text-yellow-500" title="Administrator">
                                        <i class="fas fa-crown text-xs"></i>
                                    </span>
                                @endif
                            </h3>

                            {{-- Timestamp + Post Status --}}
                            <p class="text-sm text-gray-500 flex items-center flex-wrap mt-0.5">
                                <span x-data="{ tooltip: false }" @mouseover="tooltip = true" @mouseleave="tooltip = false"
                                    class="relative flex items-center">
                                    <i class="far fa-clock mr-1 text-xs"></i>
                                    <time datetime="{{ $post->created_at->toISOString() }}">
                                        {{ $post->created_at->diffForHumans() }}
                                    </time>
                                    <span x-show="tooltip" x-transition
                                        class="absolute bottom-full left-0 mb-2 px-3 py-2 text-xs text-white bg-gray-900 rounded-lg whitespace-nowrap z-10">
                                        {{ $post->created_at->format('M j, Y \a\t g:i A') }}
                                    </span>
                                </span>

                                @if (!$post->is_public)
                                    <span
                                        class="ml-3 text-primary-600 text-xs font-medium bg-primary-50 px-2 py-1 rounded-full flex items-center">
                                        <i class="fas fa-lock mr-1 text-xs"></i>Private
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Right: Follow / Unfollow Button --}}
                    @if (auth()->id() !== $post->user->id)
                        @php
                            $isFollowing = auth()->user()->follows($post->user);
                        @endphp

                        <form action="{{ route($isFollowing ? 'users.unfollow' : 'users.follow', $post->user) }}"
                            method="POST">
                            @csrf
                            <button type="submit"
                                class="px-4 py-1 rounded-full text-sm font-medium transition-all duration-200 transform hover:-translate-y-0.5
                {{ $isFollowing ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' : 'bg-primary-600 text-white hover:bg-primary-700 shadow-md' }}">
                                <i class="fas {{ $isFollowing ? 'fa-user-check mr-1' : 'fa-user-plus mr-1' }}"></i>
                                {{ $isFollowing ? 'Following' : 'Follow' }}
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Post Actions Menu -->
                @can('update', $post)
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="text-gray-400 hover:text-gray-600 transition-colors duration-200 p-2 rounded-full hover:bg-gray-100">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 z-50 border border-gray-200">
                            <a href="{{ route('posts.edit', $post) }}"
                                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                                <i class="fas fa-edit mr-3 text-primary-600"></i>Edit Post
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200"
                                    onclick="return confirm('Are you sure you want to delete this post?')">
                                    <i class="fas fa-trash mr-3"></i>Delete Post
                                </button>
                            </form>
                        </div>
                    </div>
                @endcan
            </div>

            <!-- Post Content -->
            <div class="mb-4">
                <p class="text-gray-800 whitespace-pre-line leading-relaxed text-lg">{{ $post->content }}</p>
            </div>

            <!-- Post Image -->
            @if ($post->image)
                <div class="mb-4 rounded-xl overflow-hidden border border-gray-200">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post image" class="w-full h-auto object-cover">
                </div>
            @endif

            <!-- Post Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <div class="flex items-center space-x-6">
                    <!-- Like Button -->
                    <button
                        onclick="toggleLike(event, {{ $post->id }}, {{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }})"
                        id="like-btn-{{ $post->id }}"
                        class="flex items-center space-x-2 text-gray-600 hover:text-red-600 transition-colors duration-200 group focus:outline-none">
                        <div class="relative">
                            <i id="heart-icon-{{ $post->id }}"
                                class="{{ $post->isLikedBy(auth()->user()) ? 'fas text-red-600' : 'far' }} fa-heart text-lg transition-transform duration-200 transform group-hover:scale-110"></i>
                        </div>
                        <span id="likes-count-{{ $post->id }}"
                            class="font-medium text-sm">{{ $post->likesCount() }}</span>
                    </button>

                    <!-- Comment Button -->
                    <button
                        class="flex items-center space-x-2 text-gray-600 hover:text-primary-600 transition-colors duration-200 group focus:outline-none">
                        <i class="far fa-comment text-lg group-hover:text-primary-600"></i>
                        <span class="font-medium">{{ $post->commentsCount() }}</span>
                    </button>

                    <!-- Share Button -->
                    <button
                        class="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition-colors duration-200 group focus:outline-none">
                        <i class="far fa-share-square text-lg group-hover:text-green-600"></i>
                        <span class="font-medium">Share</span>
                    </button>
                </div>

                <!-- Privacy Badge -->
                <div
                    class="flex items-center text-sm font-medium {{ $post->is_public ? 'text-gray-500' : 'text-primary-600' }}">
                    <i class="fas {{ $post->is_public ? 'fa-globe-americas' : 'fa-lock' }} mr-2 text-xs"></i>
                    <span>{{ $post->is_public ? 'Public' : 'Only you' }}</span>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white rounded-2xl shadow-md p-6 transition-all duration-200 hover:shadow-lg">
            <!-- Comments Header -->
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="far fa-comments mr-3 text-primary-600"></i>
                    Comments
                    <span class="ml-2 bg-primary-100 text-primary-600 text-sm px-3 py-1 rounded-full">
                        {{ $post->comments->count() }}
                    </span>
                </h3>
            </div>

            <!-- Comment Form -->
            <form action="{{ route('comments.store', $post) }}" method="POST" enctype="multipart/form-data"
                class="mb-8">
                @csrf
                <div class="flex space-x-4">
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                        class="w-10 h-10 rounded-full border-2 border-primary-200 flex-shrink-0">
                    <div class="flex-1">
                        <textarea name="content" rows="3" placeholder="{{ __('Write your comment...') }}"
                            class="w-full border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none bg-gray-50 p-4 transition-all duration-200"></textarea>

                        <!-- Image Upload -->
                        <div class="flex items-center justify-between mt-3">
                            <label for="comment_image"
                                class="cursor-pointer text-gray-500 hover:text-primary-600 transition-colors duration-200 flex items-center">
                                <i class="fas fa-image mr-2"></i>
                                <span class="text-sm">Add Image</span>
                                <input type="file" name="image" id="comment_image" accept="image/*"
                                    class="hidden">
                            </label>

                            <button type="submit"
                                class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 flex items-center">
                                <i class="fas fa-paper-plane mr-2"></i>Post Comment
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse($post->comments as $comment)
                    <div class="flex space-x-4 group">
                        <!-- User Avatar -->
                        <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}"
                            class="w-10 h-10 rounded-full border-2 border-primary-200 flex-shrink-0">

                        <!-- Comment Body -->
                        <div class="flex-1">
                            <!-- Header -->
                            <div class="flex items-center justify-between mb-2 group">
                                {{-- Left: User Info + Badges + Timestamp --}}
                                <div class="flex items-center space-x-3 min-w-0">
                                    {{-- User Name --}}
                                    <a href="{{ route('profile.show', $comment->user) }}"
                                        class="font-semibold text-gray-900 hover:text-primary-600 transition-colors duration-200 truncate">
                                        {{ $comment->user->name }}
                                    </a>

                                    {{-- Verified Badge --}}
                                    @if ($comment->user->email_verified_at)
                                        <span class="text-sky-500" title="Verified User">
                                            <i class="fas fa-circle-check text-xs"></i>
                                        </span>
                                    @endif

                                    {{-- Admin Badge --}}
                                    @if ($comment->user->isAdmin())
                                        <span class="text-yellow-500" title="Administrator">
                                            <i class="fas fa-crown text-xs"></i>
                                        </span>
                                    @endif

                                    {{-- Timestamp --}}
                                    <span class="text-sm text-gray-500 flex items-center ml-2">
                                        <i class="far fa-clock mr-1 text-xs"></i>
                                        {{ $comment->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                {{-- Right: Follow / Unfollow --}}
                                @if (auth()->id() !== $comment->user->id)
                                    @php
                                        $isFollowing = auth()->user()->follows($comment->user);
                                    @endphp
                                    <form
                                        action="{{ route($isFollowing ? 'users.unfollow' : 'users.follow', $comment->user) }}"
                                        method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="px-4 py-1 rounded-full text-sm font-medium transition-all duration-200 transform hover:-translate-y-0.5
                                                {{ $isFollowing ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' : 'bg-primary-600 text-white hover:bg-primary-700 shadow-md' }}">
                                            <i
                                                class="fas {{ $isFollowing ? 'fa-user-check mr-1' : 'fa-user-plus mr-1' }}"></i>
                                            {{ $isFollowing ? 'Following' : 'Follow' }}
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 overflow-x-hidden">
                                <p class="text-gray-800 leading-relaxed break-words break-all">
                                    {{ $comment->content }}
                                </p>

                                @if ($comment->image)
                                    <div class="mt-3 rounded-lg overflow-hidden border border-gray-200 max-w-xs">
                                        <img src="{{ asset('storage/' . $comment->image) }}" alt="Comment image"
                                            class="w-full h-auto">
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Actions -->
                            <div class="flex items-center space-x-4 mt-3 text-sm text-gray-500">
                                <!-- Like Button -->
                                <button type="button"
                                    class="flex items-center space-x-1 text-gray-500 hover:text-red-600 transition-colors duration-200 group focus:outline-none"
                                    onclick="toggleCommentLike({{ $comment->id }})"
                                    id="comment-like-btn-{{ $comment->id }}">
                                    <i id="comment-heart-icon-{{ $comment->id }}"
                                        class="{{ $comment->isLikedBy(auth()->user()) ? 'fas text-red-600' : 'far' }} fa-heart text-xs transition-transform duration-200 transform group-hover:scale-110"></i>
                                    <span id="comment-likes-count-{{ $comment->id }}" class="font-medium text-xs">
                                        {{ $comment->likes->count() }}
                                    </span>
                                </button>

                                <!-- Reply Button -->
                                {{-- <button
                                    class="flex items-center space-x-1 text-gray-500 hover:text-primary-600 transition-colors duration-200 group focus:outline-none">
                                    <i
                                        class="far fa-comment text-xs transition-transform duration-200 transform group-hover:scale-110"></i>
                                    <span class="font-medium text-xs">Reply</span>
                                </button> --}}
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-comment-slash text-primary-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-700 mb-1">No comments yet</h4>
                        <p class="text-gray-500 text-sm">Be the first to share your thoughts!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

<script>
    function toggleCommentLike(commentId) {
        const btn = document.getElementById(`comment-like-btn-${commentId}`);
        const icon = document.getElementById(`comment-heart-icon-${commentId}`);
        const count = document.getElementById(`comment-likes-count-${commentId}`);
        const isLiked = icon.classList.contains('fas');
        const url = `/comments/${commentId}/${isLiked ? 'unlike' : 'like'}`;

        fetch(url, {
                method: isLiked ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.liked) {
                    icon.classList.remove('far');
                    icon.classList.add('fas', 'text-red-600');
                } else {
                    icon.classList.remove('fas', 'text-red-600');
                    icon.classList.add('far');
                }
                count.textContent = data.likes_count;
            })
            .catch(() => alert('Something went wrong.'));
    }
</script>
