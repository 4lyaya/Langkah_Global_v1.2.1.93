@extends('layouts.admin')

@section('admin-title', 'Analytics Dashboard')

@section('admin-breadcrumb')
    <li class="flex items-center">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-primary-600 hover:text-primary-500">Dashboard</a>
        <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
    </li>
    <li class="flex items-center">
        <span class="text-gray-500">Analytics</span>
    </li>
@endsection

@section('admin-content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Analytics Dashboard</h1>
                <p class="text-gray-600 mt-1">Platform statistics and user insights</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="refreshStats()"
                    class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-sync-alt"></i>
                    <span>Refresh</span>
                </button>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-calendar"></i>
                        <span>Last 30 Days</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_users']) }}</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center mt-4">
                    <span class="text-sm text-green-600 font-medium">
                        <i class="fas fa-arrow-up mr-1"></i>
                        {{ number_format($stats['new_users_today']) }} today
                    </span>
                </div>
            </div>

            <!-- Total Posts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Posts</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_posts']) }}</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <i class="fas fa-newspaper text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center mt-4">
                    <span class="text-sm text-gray-600 font-medium">
                        {{ number_format($platformStats['average_posts_per_user']) }} per user
                    </span>
                </div>
            </div>

            <!-- Total Comments -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Comments</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_comments']) }}</p>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-comments text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center mt-4">
                    <span class="text-sm text-gray-600 font-medium">
                        {{ number_format($platformStats['average_comments_per_post']) }} per post
                    </span>
                </div>
            </div>

            <!-- Active Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Users (30d)</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['active_users']) }}</p>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg">
                        <i class="fas fa-chart-line text-orange-600 text-xl"></i>
                    </div>
                </div>
                <div class="flex items-center mt-4">
                    <span class="text-sm text-gray-600 font-medium">
                        Engagement: {{ $platformStats['engagement_rate'] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- User Growth Chart -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">User Growth (Last 30 Days)</h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-users"></i>
                        <span>Total: {{ $stats['total_users'] }}</span>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>

            <!-- Post Growth Chart -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Post Activity (Last 30 Days)</h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-newspaper"></i>
                        <span>Total: {{ $stats['total_posts'] }}</span>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="postGrowthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Platform Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Account Types -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Types</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Public Accounts</span>
                        </div>
                        <span
                            class="text-sm font-bold text-gray-900">{{ number_format($platformStats['public_accounts']) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-700">Private Accounts</span>
                        </div>
                        <span
                            class="text-sm font-bold text-gray-900">{{ number_format($platformStats['private_accounts']) }}</span>
                    </div>
                </div>
            </div>

            <!-- Language Distribution -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Language Distribution</h3>
                <div class="space-y-3">
                    @foreach ($languageDistribution as $language)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">
                                @switch($language->language)
                                    @case('en')
                                        English
                                    @break

                                    @case('id')
                                        Indonesian
                                    @break

                                    @case('zh')
                                        Chinese
                                    @break

                                    @default
                                        {{ strtoupper($language->language) }}
                                @endswitch
                            </span>
                            <span class="text-sm font-bold text-gray-900">{{ $language->count }} users</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Platform Metrics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Platform Metrics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Avg Posts per User</span>
                        <span class="text-sm font-bold text-gray-900">{{ $platformStats['average_posts_per_user'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Avg Comments per Post</span>
                        <span
                            class="text-sm font-bold text-gray-900">{{ $platformStats['average_comments_per_post'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Engagement Rate</span>
                        <span class="text-sm font-bold text-gray-900">{{ $platformStats['engagement_rate'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Content Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Users by Posts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Users by Posts</h3>
                <div class="space-y-4">
                    @foreach ($topUsersByPosts as $index => $user)
                        <div
                            class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-sm font-bold text-primary-600">
                                    {{ $index + 1 }}
                                </div>
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                    class="w-10 h-10 rounded-full border-2 border-gray-200">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ '@' . $user->username }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">{{ $user->posts_count }} posts</p>
                                <p class="text-xs text-gray-500">{{ $user->followers_count }} followers</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Posts by Engagement -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Posts by Engagement</h3>
                <div class="space-y-4">
                    @foreach ($topPostsByEngagement as $index => $post)
                        <div class="p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200 border border-gray-100">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-2">
                                    <div
                                        class="w-6 h-6 rounded-full bg-primary-100 flex items-center justify-center text-xs font-bold text-primary-600">
                                        {{ $index + 1 }}
                                    </div>
                                    <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                                        class="w-6 h-6 rounded-full">
                                    <span class="text-sm font-medium text-gray-900">{{ $post->user->name }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 mb-2 line-clamp-2">{{ Str::limit($post->content, 100) }}</p>
                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                <span class="flex items-center space-x-1">
                                    <i class="fas fa-heart"></i>
                                    <span>{{ $post->likes_count }} likes</span>
                                </span>
                                <span class="flex items-center space-x-1">
                                    <i class="fas fa-comment"></i>
                                    <span>{{ $post->comments_count }} comments</span>
                                </span>
                                <span class="flex items-center space-x-1">
                                    <i class="fas fa-chart-bar"></i>
                                    <span>{{ $post->likes_count + $post->comments_count }} engagement</span>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Users</h3>
                <div class="space-y-3">
                    @foreach ($recentUsers as $user)
                        <div
                            class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                    class="w-10 h-10 rounded-full border-2 border-gray-200">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Posts</h3>
                <div class="space-y-3">
                    @foreach ($recentPosts as $post)
                        <div class="p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200 border border-gray-100">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-2">
                                    <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}"
                                        class="w-6 h-6 rounded-full">
                                    <span class="text-sm font-medium text-gray-900">{{ $post->user->name }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 line-clamp-2">{{ Str::limit($post->content, 80) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Initialize charts when page loads
            document.addEventListener('DOMContentLoaded', function() {
                initUserGrowthChart();
                initPostGrowthChart();
            });

            function initUserGrowthChart() {
                const ctx = document.getElementById('userGrowthChart').getContext('2d');
                const userGrowthData = @json($userGrowth);

                const dates = userGrowthData.map(item => {
                    const date = new Date(item.date);
                    return date.toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric'
                    });
                });

                const counts = userGrowthData.map(item => item.count);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'New Users',
                            data: counts,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            function initPostGrowthChart() {
                const ctx = document.getElementById('postGrowthChart').getContext('2d');
                const postGrowthData = @json($postGrowth);

                const dates = postGrowthData.map(item => {
                    const date = new Date(item.date);
                    return date.toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric'
                    });
                });

                const counts = postGrowthData.map(item => item.count);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Posts Created',
                            data: counts,
                            backgroundColor: 'rgba(16, 185, 129, 0.6)',
                            borderColor: '#10b981',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            function refreshStats() {
                // Show loading state
                const button = event.target;
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Refreshing...</span>';
                button.disabled = true;

                // Fetch latest stats
                fetch('{{ route('admin.stats') }}')
                    .then(response => response.json())
                    .then(data => {
                        // Update stats cards
                        updateStatsCards(data);

                        // Restore button
                        setTimeout(() => {
                            button.innerHTML = originalHTML;
                            button.disabled = false;

                            // Show success message
                            showNotification('Stats updated successfully!', 'success');
                        }, 1000);
                    })
                    .catch(error => {
                        console.error('Error refreshing stats:', error);
                        button.innerHTML = originalHTML;
                        button.disabled = false;
                        showNotification('Failed to refresh stats', 'error');
                    });
            }

            function updateStatsCards(data) {
                // Update users card
                document.querySelector('[data-stat="total-users"]').textContent = data.users.total.toLocaleString();
                document.querySelector('[data-stat="today-users"]').textContent = data.users.today;

                // Update posts card
                document.querySelector('[data-stat="total-posts"]').textContent = data.posts.total.toLocaleString();

                // Update engagement card
                document.querySelector('[data-stat="engagement-rate"]').textContent = data.engagement.avg_engagement;
            }

            function showNotification(message, type = 'success') {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
                notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

                document.body.appendChild(notification);

                // Remove notification after 3 seconds
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }
        </script>
    @endpush

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
