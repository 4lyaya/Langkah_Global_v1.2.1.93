@extends('layouts.app')

@section('title', 'Search Users - LangkahGlobal')

@section('content')
    <div class="min-h-screen bg-gray-50 py-4 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-6 sm:mb-8">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 sm:mb-4">Search Users</h1>
                <p class="text-sm sm:text-base text-gray-600">Find and connect with other users on LangkahGlobal</p>
            </div>

            <!-- Search Box -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-md p-4 sm:p-6 mb-6 sm:mb-8">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 sm:pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-base sm:text-lg"></i>
                    </div>
                    <input type="text" id="searchInput" placeholder="Search by username or name..."
                        class="w-full pl-10 sm:pl-12 pr-4 py-3 sm:py-4 text-base sm:text-lg border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                        autocomplete="off">
                </div>
            </div>

            <!-- Loading Indicator -->
            <div id="loadingIndicator" class="hidden text-center py-6 sm:py-8">
                <div class="inline-flex items-center px-4 py-2 bg-white rounded-lg shadow">
                    <i class="fas fa-spinner fa-spin text-primary-600 mr-3"></i>
                    <span class="text-sm sm:text-base text-gray-700">Searching users...</span>
                </div>
            </div>

            <!-- Initial State -->
            <div id="initialState" class="text-center py-8 sm:py-12">
                <div
                    class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                    <i class="fas fa-search text-gray-400 text-2xl sm:text-3xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">Start Searching</h3>
                <p class="text-sm sm:text-base text-gray-500 max-w-md mx-auto px-4">
                    Enter a username or name in the search box above to find other users on the platform.
                </p>
            </div>

            <!-- No Results -->
            <div id="noResults" class="hidden text-center py-8 sm:py-12">
                <div
                    class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                    <i class="fas fa-users-slash text-gray-400 text-2xl sm:text-3xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">No Users Found</h3>
                <p class="text-sm sm:text-base text-gray-500 max-w-md mx-auto px-4">
                    We couldn't find any users matching your search. Try different keywords.
                </p>
            </div>

            <!-- Results Container -->
            <div id="resultsContainer" class="space-y-3 sm:space-y-4 hidden">
                <!-- Results will be populated here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- User Card Template -->
    <template id="userCardTemplate">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-md p-4 sm:p-6 hover:shadow-lg transition-all duration-200">
            <div class="flex items-center justify-between gap-3 sm:gap-4">
                <!-- Left: Profile Photo + Name + Icons -->
                <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                    <!-- Profile Photo -->
                    <div class="flex-shrink-0">
                        <img class="h-12 w-12 sm:h-16 sm:w-16 rounded-full border-2 border-primary-200 user-profile-photo object-cover"
                            src="" alt="Profile Photo">
                    </div>

                    <!-- Name + Icons -->
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900 user-name truncate"></h3>
                            <div class="flex items-center gap-1 flex-shrink-0">
                                <!-- Verified Badge -->
                                <span class="user-verified-badge hidden text-sky-500" title="Verified User">
                                    <i class="fas fa-circle-check text-xs sm:text-sm"></i>
                                </span>

                                <!-- Private Badge -->
                                {{-- <span class="user-private-badge hidden text-blue-500" title="Private Account">
                                    <i class="fas fa-eye-slash text-xs sm:text-sm"></i>
                                </span> --}}

                                <!-- Admin Badge -->
                                <span class="user-admin-badge hidden text-blue-600" title="Administrator">
                                    <i class="fas fa-user-shield text-xs sm:text-sm"></i>
                                </span>

                                <!-- Super Admin Badge -->
                                <span class="user-super-admin-badge hidden text-purple-600" title="Super Administrator">
                                    <i class="fas fa-crown text-xs sm:text-sm"></i>
                                </span>
                            </div>
                        </div>
                        <p class="text-sm sm:text-base text-gray-600 user-username truncate"></p>
                    </div>
                </div>

                <!-- Right: Action Button -->
                <div class="flex-shrink-0">
                    <a href="#" class="user-profile-link">
                        <button
                            class="bg-primary-600 text-white px-4 sm:px-6 py-2 rounded-lg sm:rounded-xl text-sm sm:text-base font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:scale-105 flex items-center whitespace-nowrap">
                            <i class="fas fa-eye mr-1.5 sm:mr-2"></i>
                            <span class="hidden xs:inline">View</span>
                            <span class="xs:hidden">View</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const resultsContainer = document.getElementById('resultsContainer');
            const initialState = document.getElementById('initialState');
            const noResults = document.getElementById('noResults');
            const loadingIndicator = document.getElementById('loadingIndicator');
            const userCardTemplate = document.getElementById('userCardTemplate');

            let searchTimeout;

            // Debounced search function
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();

                // Clear previous timeout
                clearTimeout(searchTimeout);

                // Hide all states initially
                initialState.classList.add('hidden');
                noResults.classList.add('hidden');
                resultsContainer.classList.add('hidden');
                loadingIndicator.classList.add('hidden');

                if (query.length === 0) {
                    initialState.classList.remove('hidden');
                    return;
                }

                if (query.length < 2) {
                    return;
                }

                // Show loading indicator
                loadingIndicator.classList.remove('hidden');

                // Set new timeout for search
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 500);
            });

            // Focus search input on page load
            searchInput.focus();

            function performSearch(query) {
                fetch(`{{ route('search.users') }}?query=${encodeURIComponent(query)}`, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Hide loading indicator
                        loadingIndicator.classList.add('hidden');

                        if (data.success && data.users.length > 0) {
                            displayResults(data.users);
                        } else {
                            showNoResults();
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        loadingIndicator.classList.add('hidden');
                        showNoResults();
                    });
            }

            function displayResults(users) {
                resultsContainer.innerHTML = '';

                users.forEach(user => {
                    const userCard = userCardTemplate.content.cloneNode(true);

                    // Fill user data
                    userCard.querySelector('.user-profile-photo').src = user.profile_photo_url;
                    userCard.querySelector('.user-profile-photo').alt = user.name;
                    userCard.querySelector('.user-name').textContent = user.name;
                    userCard.querySelector('.user-username').textContent = `@${user.username}`;
                    userCard.querySelector('.user-profile-link').href = user.profile_url;

                    // Reset dulu (opsional, jika reuse card)
                    const adminBadge = userCard.querySelector('.user-admin-badge');
                    const superAdminBadge = userCard.querySelector('.user-super-admin-badge');
                    adminBadge.classList.add('hidden');
                    superAdminBadge.classList.add('hidden');

                    // Tampilkan badge berdasarkan role
                    if (user.is_super_admin) {
                        superAdminBadge.classList.remove('hidden');
                    } else if (user.is_admin) {
                        adminBadge.classList.remove('hidden');
                    }

                    // Existing logic for verified & private
                    if (user.is_verified) {
                        userCard.querySelector('.user-verified-badge').classList.remove('hidden');
                    }

                    // if (user.is_private) {
                    //     userCard.querySelector('.user-private-badge').classList.remove('hidden');
                    // }

                    resultsContainer.appendChild(userCard);
                });

                resultsContainer.classList.remove('hidden');
                noResults.classList.add('hidden');
                initialState.classList.add('hidden');
            }

            function showNoResults() {
                resultsContainer.classList.add('hidden');
                initialState.classList.add('hidden');
                noResults.classList.remove('hidden');
            }

            // Handle Enter key press
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = this.value.trim();
                    if (query.length >= 2) {
                        clearTimeout(searchTimeout);
                        performSearch(query);
                    }
                }
            });
        });
    </script>

    <style>
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, transform, box-shadow;
            transition-duration: 200ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Custom breakpoint for very small screens */
        @media (min-width: 400px) {
            .xs\:inline {
                display: inline;
            }

            .xs\:hidden {
                display: none;
            }
        }
    </style>
@endpush
