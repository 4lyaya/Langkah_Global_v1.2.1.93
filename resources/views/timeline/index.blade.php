@extends('layouts.app')

@section('title', __('Timeline'))

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Create Post Card -->
        <div class="bg-white rounded-2xl shadow-md p-5 mb-6 transition-shadow hover:shadow-xl">
            <form id="createPostForm" enctype="multipart/form-data">
                @csrf
                <div class="flex space-x-4">
                    <!-- User Avatar -->
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                        class="w-12 h-12 rounded-full border-2 border-primary-200 object-cover">

                    <div class="flex-1 flex flex-col">
                        <!-- Textarea -->
                        <textarea name="content" rows="3" placeholder="What's on your mind?"
                            class="w-full p-4 mb-3 border border-gray-300 rounded-xl resize-none bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"></textarea>

                        <!-- Image Preview -->
                        <div id="imagePreview" class="mb-3 hidden">
                            <div
                                class="relative w-36 h-36 mx-auto border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                                <img id="previewImage"
                                    class="w-full h-full object-cover transition-transform duration-200 hover:scale-105">
                                <button type="button" onclick="removeImage()"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-7 h-7 flex items-center justify-center hover:bg-red-600">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <!-- Image Upload -->
                                <label for="image"
                                    class="cursor-pointer text-gray-500 hover:text-primary-600 transition-colors">
                                    <i class="fas fa-image text-lg"></i>
                                    <input type="file" name="image" id="image" accept="image/*" class="hidden"
                                        onchange="previewFile()">
                                </label>

                                <!-- Public Toggle -->
                                {{-- <div class="flex items-center space-x-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_public" value="1" checked class="sr-only peer">
                                        <div
                                            class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-primary-600 peer-focus:ring-2 peer-focus:ring-primary-300 relative after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-gray-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full peer-checked:after:border-white">
                                        </div>
                                    </label>
                                    <span class="text-sm text-gray-600 font-medium">Public</span>
                                </div> --}}
                            </div>

                            <!-- Submit Button -->
                            <button type="button" id="submitPostBtn"
                                class="bg-primary-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-transform transform hover:-translate-y-0.5 flex items-center focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                                <i class="fas fa-paper-plane mr-2"></i>Post
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Posts Container -->
        <div id="posts-container" class="space-y-6">
            @include('posts.partials.posts', ['posts' => $posts])
        </div>

        <!-- Load More Button -->
        @if ($posts->hasMorePages())
            <div id="load-more-container" class="text-center mt-8">
                <button id="load-more"
                    class="bg-white text-primary-600 px-8 py-3 rounded-xl shadow-md hover:bg-primary-50 transition-all duration-200 transform hover:-translate-y-0.5 border border-primary-200 font-semibold flex items-center mx-auto">
                    <i class="fas fa-spinner fa-spin hidden mr-2" id="load-spinner"></i>
                    Load More Posts
                </button>
            </div>
        @endif

        <!-- No Posts Message -->
        @if ($posts->count() === 0)
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-feather text-primary-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts yet</h3>
                <p class="text-gray-500 mb-6">Be the first to share something with the community!</p>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        // ==============================
        // 🔹 Image Preview & Remove
        // ==============================
        function previewFile() {
            const file = document.getElementById('image').files[0];
            const preview = document.getElementById('previewImage');
            const previewContainer = document.getElementById('imagePreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            document.getElementById('image').value = '';
            document.getElementById('imagePreview').classList.add('hidden');
        }

        // ==============================
        // 🔹 CREATE POST (AJAX)
        // ==============================
        const postForm = document.getElementById('createPostForm');
        const postButton = document.getElementById('submitPostBtn');

        if (postButton && postForm) {
            postButton.addEventListener('click', function(e) {
                e.preventDefault();

                const formData = new FormData(postForm);
                postButton.disabled = true;
                postButton.classList.add('opacity-50', 'cursor-not-allowed');

                fetch("{{ route('posts.store') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').content,
                            "X-Requested-With": "XMLHttpRequest",
                            "Accept": "application/json"
                        },
                        body: formData
                    })
                    .then(res => {
                        if (!res.ok) throw res;
                        return res.json();
                    })
                    .then(data => {
                        postForm.reset();
                        removeImage();

                        if (data.html) {
                            const container = document.getElementById('posts-container');
                            container.insertAdjacentHTML('afterbegin', data.html);
                        }

                        const notif = document.createElement('div');
                        notif.className =
                            'fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg animate-bounce';
                        notif.textContent = 'Post berhasil dibuat!';
                        document.body.appendChild(notif);
                        setTimeout(() => notif.remove(), 2000);
                    })
                    .catch(async err => {
                        let msg = 'Gagal mengirim post.';
                        try {
                            const data = await err.json();
                            if (data.message) msg = data.message;
                        } catch {}
                        alert(msg);
                    })
                    .finally(() => {
                        postButton.disabled = false;
                        postButton.classList.remove('opacity-50', 'cursor-not-allowed');
                    });
            });
        }

        // ==============================
        // 🔹 INFINITE SCROLL
        // ==============================
        let page = 2;
        let isLoading = false;

        function loadMorePosts() {
            if (isLoading) return;
            isLoading = true;

            const loadMoreBtn = document.getElementById('load-more');
            const loadSpinner = document.getElementById('load-spinner');

            loadMoreBtn?.setAttribute('disabled', true);
            loadSpinner?.classList.remove('hidden');

            fetch(`?page=${page}`, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.html) {
                        document.getElementById('posts-container').insertAdjacentHTML('beforeend', data.html);
                        page++;
                        if (!data.next_page) document.getElementById('load-more-container')?.remove();
                    } else {
                        document.getElementById('load-more-container')?.remove();
                    }
                })
                .catch(e => console.error('Error loading more posts:', e))
                .finally(() => {
                    isLoading = false;
                    loadMoreBtn?.removeAttribute('disabled');
                    loadSpinner?.classList.add('hidden');
                });
        }

        // Tombol manual
        document.getElementById('load-more')?.addEventListener('click', loadMorePosts);

        // Auto load on scroll
        window.addEventListener('scroll', () => {
            const container = document.getElementById('load-more-container');
            if (container && window.innerHeight + window.scrollY >= document.body.offsetHeight - 1000) {
                loadMorePosts();
            }
        });
    </script>
@endpush
