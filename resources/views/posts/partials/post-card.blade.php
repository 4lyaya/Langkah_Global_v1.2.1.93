<div class="bg-white rounded-2xl shadow-md p-6 mb-6 post-item transition-all duration-200 hover:shadow-lg">
    <!-- Post Header -->
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-start justify-between space-x-4">
            {{-- Left: User Profile & Info --}}
            <div class="flex items-center space-x-3 min-w-0">
                {{-- User Profile Image --}}
                <a href="{{ route('profile.show', $post->user) }}" class="flex-shrink-0">
                    <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                        class="w-12 h-12 rounded-full border-2 border-primary-200">
                </a>

                {{-- User Info --}}
                <div class="min-w-0">
                    <div class="flex items-center space-x-1">
                        <a href="{{ route('profile.show', $post->user) }}"
                            class="font-semibold text-gray-900 hover:text-primary-600 transition-colors duration-200 truncate">
                            {{ $post->user->name }}
                        </a>

                        {{-- Verified Badge --}}
                        @if ($post->user->email_verified_at)
                            <span class="text-sky-500" title="Verified User">
                                <i class="fas fa-circle-check text-xs"></i>
                            </span>
                        @endif

                        {{-- Role Badge --}}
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

                    <p class="text-sm text-gray-500 flex items-center flex-wrap mt-0.5">
                        <a href="{{ route('posts.show', $post) }}"
                            class="hover:text-primary-600 transition-colors duration-200 flex items-center">
                            <i class="far fa-clock mr-1 text-xs"></i>
                            <time datetime="{{ $post->created_at->toISOString() }}">
                                {{ $post->created_at->diffForHumans() }}
                            </time>
                        </a>

                        @if (!$post->is_public)
                            <span
                                class="ml-2 text-primary-600 text-xs font-medium bg-primary-50 px-2 py-1 rounded-full flex items-center">
                                <i class="fas fa-lock mr-1 text-xs"></i>
                                Private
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
                    {{-- <a href="{{ route('posts.edit', $post) }}"
                        class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 transition-colors duration-200">
                        <i class="fas fa-edit mr-3 text-primary-600"></i>Edit
                    </a> --}}
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200"
                            onclick="return confirm('Are you sure you want to delete this post?')">
                            <i class="fas fa-trash mr-3"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>

    <!-- Post Content -->
    <div class="mb-4">
        <p class="text-gray-800 whitespace-pre-line leading-relaxed break-words overflow-hidden text-ellipsis">
            {{ $post->content }}
        </p>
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
            <form action="{{ route($post->isLikedBy(auth()->user()) ? 'posts.unlike' : 'posts.like', $post) }}"
                method="POST" class="flex items-center">
                @csrf
                @if ($post->isLikedBy(auth()->user()))
                    @method('DELETE')
                @endif

                <button
                    onclick="toggleLike(event, {{ $post->id }}, {{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }})"
                    id="like-btn-{{ $post->id }}"
                    class="flex items-center space-x-2 text-gray-600 hover:text-red-600 transition-colors duration-200 group">
                    <i id="heart-icon-{{ $post->id }}"
                        class="{{ $post->isLikedBy(auth()->user()) ? 'fas text-red-600' : 'far' }} fa-heart text-lg transition-transform duration-200 transform group-hover:scale-110"></i>
                    <span id="likes-count-{{ $post->id }}"
                        class="font-medium text-sm">{{ $post->likesCount() }}</span>
                </button>
            </form>

            <!-- Comment Button -->
            <a href="{{ route('posts.show', $post) }}"
                class="flex items-center space-x-2 text-gray-600 hover:text-primary-600 transition-colors duration-200 group">
                <i class="far fa-comment text-lg group-hover:text-primary-600"></i>
                <span class="font-medium text-sm">{{ $post->commentsCount() }}</span>
            </a>

            <!-- Share Button -->
            <button
                class="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition-colors duration-200 group">
                <i class="far fa-share-square text-lg group-hover:text-green-600"></i>
                <span class="font-medium text-sm">Share</span>
            </button>
        </div>

        {{-- @if (!$post->is_public)
            <div class="flex items-center text-primary-600 text-sm font-medium">
                <i class="fas fa-lock mr-1 text-xs"></i>
                <span>Only you</span>
            </div>
        @else
            <div class="flex items-center text-gray-500 text-sm">
                <i class="fas fa-globe-americas mr-1 text-xs"></i>
                <span>Public</span>
            </div>
        @endif --}}
    </div>
</div>

<script>
    async function toggleLike(event, postId, isLiked) {
        event.preventDefault();
        const url = `/posts/${postId}/${isLiked ? 'unlike' : 'like'}`;
        const method = isLiked ? 'DELETE' : 'POST';

        const res = await fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();
        const icon = document.getElementById(`heart-icon-${postId}`);
        const count = document.getElementById(`likes-count-${postId}`);
        const btn = document.getElementById(`like-btn-${postId}`);

        if (data.liked) {
            icon.classList.remove('far');
            icon.classList.add('fas', 'text-red-600');
            btn.setAttribute('onclick', `toggleLike(event, ${postId}, true)`);
        } else {
            icon.classList.remove('fas', 'text-red-600');
            icon.classList.add('far');
            btn.setAttribute('onclick', `toggleLike(event, ${postId}, false)`);
        }

        count.textContent = data.likes_count;
    }
</script>
