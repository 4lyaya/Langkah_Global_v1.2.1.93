@extends('layouts.app')

@section('title', __('Create Post'))

@section('content')
    <div class="min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Create New Post</h1>
                <p class="text-gray-600">Share your thoughts with the community</p>
            </div>

            <!-- Create Post Card -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" id="createPostForm">
                    @csrf

                    <!-- Content -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            What's on your mind? *
                        </label>
                        <textarea name="content" id="content" rows="6" placeholder="Share your thoughts, ideas, or experiences..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 resize-none"
                            maxlength="500">{{ old('content') }}</textarea>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-xs text-gray-500" id="charCount">0/500 characters</span>
                            @error('content')
                                <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            Add Image (Optional)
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
                                    <p class="text-sm font-medium text-gray-700">Click to upload image</p>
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
                                    {{ old('is_public', true) ? 'checked' : '' }}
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
                                    {{ !old('is_public', true) ? 'checked' : '' }}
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
                        <a href="{{ url()->previous() }}"
                            class="px-6 py-3 text-gray-700 bg-gray-200 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back
                        </a>

                        <button type="submit"
                            class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Create Post
                        </button>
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
            const removeImage = document.getElementById('removeImage');
            const form = document.getElementById('createPostForm');

            // Character count
            contentTextarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/500 characters`;

                if (length > 450) {
                    charCount.classList.add('text-orange-500');
                } else {
                    charCount.classList.remove('text-orange-500');
                }
            });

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

            // Remove image
            removeImage.addEventListener('click', function() {
                imageInput.value = '';
                imagePreview.classList.add('hidden');
                uploadArea.classList.remove('hidden');
            });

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

            // Form submission
            form.addEventListener('submit', function(e) {
                const content = contentTextarea.value.trim();
                const image = imageInput.files[0];

                if (!content && !image) {
                    e.preventDefault();
                    alert('Please add some content or an image to your post.');
                    return false;
                }
            });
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
