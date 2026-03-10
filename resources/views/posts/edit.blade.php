@extends('layouts.app')

@section('title', __('Edit Post'))

@section('content')
    <div class="min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Edit Post</h1>
                <p class="text-gray-600">Update your post content and settings</p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-600"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Edit Post Card -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data"
                    id="editPostForm">
                    @csrf
                    @method('PUT')

                    <!-- Content -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Post Content *
                        </label>
                        <textarea name="content" id="content" rows="6" placeholder="Share your thoughts, ideas, or experiences..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 resize-none"
                            maxlength="500">{{ old('content', $post->content) }}</textarea>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-xs text-gray-500"
                                id="charCount">{{ strlen(old('content', $post->content)) }}/500
                                characters</span>
                            @error('content')
                                <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Current Image -->
                    @if ($post->image && !request()->has('remove_image'))
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Image
                            </label>
                            <div class="relative inline-block">
                                <img src="{{ Storage::disk('public')->url($post->image) }}" alt="Post image"
                                    class="max-w-full h-64 rounded-lg shadow-md object-cover">
                                <div class="absolute top-2 right-2 flex space-x-2">
                                    <button type="button"
                                        onclick="confirm('Are you sure you want to remove this image?') && removeCurrentImage()"
                                        class="bg-red-500 text-white rounded-full p-2 hover:bg-red-600 transition-colors duration-200"
                                        title="Remove Image">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="remove_image" id="remove_image"
                                value="{{ old('remove_image', 0) }}">
                            <p class="text-xs text-gray-500 mt-2">Click the trash icon to remove the current image</p>
                        </div>
                    @endif

                    <!-- New Image Upload -->
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $post->image && !old('remove_image') ? 'Replace Image' : 'Add Image (Optional)' }}
                        </label>

                        <!-- Image Preview -->
                        <div id="imagePreview" class="hidden mb-4">
                            <div class="relative inline-block">
                                <img id="previewImage" class="max-w-full h-64 rounded-lg shadow-md object-cover">
                                <button type="button" id="removeImage"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-2 hover:bg-red-600 transition-colors duration-200">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div id="uploadArea"
                            class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-primary-400 transition-colors duration-200 cursor-pointer">
                            <input type="file" name="image" id="image" accept="image/*" class="hidden">
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto">
                                    <i class="fas fa-camera text-primary-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">
                                        {{ $post->image && !old('remove_image') ? 'Click to replace image' : 'Click to upload image' }}
                                    </p>
                                    <p class="text-xs text-gray-500">PNG, JPG, JPEG up to 2MB</p>
                                </div>
                            </div>
                        </div>
                        @error('image')
                            <span class="text-xs text-red-600 mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Privacy Settings -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Post Visibility
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="is_public" value="1"
                                    {{ old('is_public', $post->is_public) == 1 ? 'checked' : '' }}
                                    class="text-primary-600 focus:ring-primary-500">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-globe-americas text-green-500"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Public</span>
                                        <p class="text-xs text-gray-500">Anyone can see this post</p>
                                    </div>
                                </div>
                            </label>

                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="is_public" value="0"
                                    {{ old('is_public', $post->is_public) == 0 ? 'checked' : '' }}
                                    class="text-primary-600 focus:ring-primary-500">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-lock text-blue-500"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">Private</span>
                                        <p class="text-xs text-gray-500">Only your followers can see this post</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('is_public')
                            <span class="text-xs text-red-600 mt-2">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <div class="flex items-center space-x-3">
                            <a href="{{ url()->previous() }}"
                                class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone.')"
                                    class="px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-all duration-200 flex items-center">
                                    <i class="fas fa-trash mr-2"></i>
                                    Delete
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center space-x-3">
                            <a href="{{ route('posts.show', $post) }}"
                                class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                View Post
                            </a>

                            <button type="submit"
                                class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md flex items-center">
                                <i class="fas fa-save mr-2"></i>
                                Update Post
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mt-6 bg-red-50 border border-red-200 rounded-xl p-4">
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
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contentTextarea = document.getElementById('content');
            const charCount = document.getElementById('charCount');
            const imageInput = document.getElementById('image');
            const uploadArea = document.getElementById('uploadArea');
            const imagePreview = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');
            const removeImageBtn = document.getElementById('removeImage');
            const form = document.getElementById('editPostForm');
            const removeImageInput = document.getElementById('remove_image');

            // Initialize character count
            updateCharCount();

            // Character count
            contentTextarea.addEventListener('input', updateCharCount);

            function updateCharCount() {
                const length = contentTextarea.value.length;
                charCount.textContent = `${length}/500 characters`;

                if (length > 450) {
                    charCount.classList.add('text-orange-500');
                } else {
                    charCount.classList.remove('text-orange-500');
                }
            }

            // Image upload handling
            uploadArea.addEventListener('click', function() {
                imageInput.click();
            });

            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                        uploadArea.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Remove new image
            removeImageBtn.addEventListener('click', function() {
                imageInput.value = '';
                imagePreview.classList.add('hidden');
                uploadArea.classList.remove('hidden');
            });

            // Remove current image function
            window.removeCurrentImage = function() {
                removeImageInput.value = '1';
                // Hide the current image section
                const currentImageSection = document.querySelector('.mb-6:has(#remove_image)');
                if (currentImageSection) {
                    currentImageSection.style.display = 'none';
                }
                // Update the upload area label
                const uploadLabel = document.querySelector('label[for="image"]');
                if (uploadLabel) {
                    uploadLabel.textContent = 'Add Image (Optional)';
                }
                const uploadText = uploadArea.querySelector('p.text-sm');
                if (uploadText) {
                    uploadText.textContent = 'Click to upload image';
                }
            };

            // Check if we have old input for remove_image
            if (removeImageInput && removeImageInput.value === '1') {
                const currentImageSection = document.querySelector('.mb-6:has(#remove_image)');
                if (currentImageSection) {
                    currentImageSection.style.display = 'none';
                }
            }

            // Drag and drop functionality
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('border-primary-400', 'bg-primary-50');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('border-primary-400', 'bg-primary-50');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('border-primary-400', 'bg-primary-50');

                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    imageInput.files = e.dataTransfer.files;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                        uploadArea.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                const content = contentTextarea.value.trim();
                const image = imageInput.files[0];
                const hasCurrentImage = {{ $post->image ? 'true' : 'false' }};
                const removeCurrentImage = removeImageInput ? removeImageInput.value === '1' : false;

                if (!content && !image && (!hasCurrentImage || removeCurrentImage)) {
                    e.preventDefault();
                    alert('Please add some content or an image to your post.');
                    return false;
                }
            });

            // Handle page refresh - preserve form state
            window.addEventListener('beforeunload', function() {
                // Store form state in sessionStorage
                sessionStorage.setItem('postEditFormContent', contentTextarea.value);
                if (removeImageInput) {
                    sessionStorage.setItem('postEditRemoveImage', removeImageInput.value);
                }
            });

            // Restore form state on page load
            const savedContent = sessionStorage.getItem('postEditFormContent');
            const savedRemoveImage = sessionStorage.getItem('postEditRemoveImage');

            if (savedContent) {
                contentTextarea.value = savedContent;
                updateCharCount();
                sessionStorage.removeItem('postEditFormContent');
            }

            if (savedRemoveImage && removeImageInput) {
                removeImageInput.value = savedRemoveImage;
                if (savedRemoveImage === '1') {
                    window.removeCurrentImage();
                }
                sessionStorage.removeItem('postEditRemoveImage');
            }
        });
    </script>

    <style>
        #uploadArea:hover {
            border-color: #0ea5e9;
            background-color: #f0f9ff;
        }

        #previewImage {
            max-height: 400px;
            object-fit: cover;
        }
    </style>
@endpush
