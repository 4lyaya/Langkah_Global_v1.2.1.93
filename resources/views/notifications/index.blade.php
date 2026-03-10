@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Notifications Card -->
        <div class="bg-white rounded-2xl shadow-md p-8 transition-all duration-200 hover:shadow-lg">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-bell text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
                        <p class="text-gray-600 mt-1">Stay updated with your latest activities</p>
                    </div>
                </div>

                @if ($notifications->count() > 0)
                    <form action="{{ route('notifications.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="flex items-center px-4 py-2 text-red-600 hover:text-red-700 font-medium transition-colors duration-200"
                            onclick="return confirm('Are you sure you want to clear all notifications?')">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Clear All
                        </button>
                    </form>
                @endif
            </div>

            <!-- Notifications List -->
            <div class="space-y-4">
                @forelse($notifications as $notification)
                    <div
                        class="flex items-start space-x-4 p-6 rounded-2xl border border-gray-200 transition-all duration-200 hover:border-primary-300 {{ $notification->read_at ? 'bg-white' : 'bg-primary-50 border-primary-200' }}">
                        <!-- Notification Icon -->
                        <div class="flex-shrink-0">
                            <div
                                class="w-12 h-12 rounded-xl {{ $notification->read_at ? 'bg-gray-100' : 'bg-primary-100' }} flex items-center justify-center">
                                @switch($notification->type)
                                    @case('new_post')
                                        <i
                                            class="fas fa-feather text-lg {{ $notification->read_at ? 'text-gray-600' : 'text-primary-600' }}"></i>
                                    @break

                                    @case('new_comment')
                                    @case('comment_reply')
                                        <i
                                            class="fas fa-comment text-lg {{ $notification->read_at ? 'text-gray-600' : 'text-primary-600' }}"></i>
                                    @break

                                    @case('post_like')
                                    @case('comment_like')
                                        <i
                                            class="fas fa-heart text-lg {{ $notification->read_at ? 'text-gray-600' : 'text-primary-600' }}"></i>
                                    @break

                                    @case('new_follower')
                                        <i
                                            class="fas fa-user-plus text-lg {{ $notification->read_at ? 'text-gray-600' : 'text-primary-600' }}"></i>
                                    @break

                                    @default
                                        <i
                                            class="fas fa-bell text-lg {{ $notification->read_at ? 'text-gray-600' : 'text-primary-600' }}"></i>
                                @endswitch
                            </div>
                        </div>

                        <!-- Notification Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-800 leading-relaxed {{ $notification->read_at ? '' : 'font-medium' }}">
                                {{ $notification->data['message'] }}
                            </p>
                            <p class="text-sm text-gray-500 mt-2 flex items-center">
                                <i class="far fa-clock mr-1 text-xs"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Mark as Read Button -->
                        @if (!$notification->read_at)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="flex-shrink-0 w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center hover:bg-primary-700 transition-colors duration-200 transform hover:scale-105"
                                    title="Mark as read">
                                    <i class="fas fa-check text-xs"></i>
                                </button>
                            </form>
                        @else
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-gray-500 text-xs"></i>
                            </div>
                        @endif
                    </div>
                    @empty
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-3">No notifications yet</h3>
                            <p class="text-gray-500 max-w-sm mx-auto mb-8">
                                When you get notifications, they'll appear here. Stay tuned for updates from your network!
                            </p>
                            <a href="{{ route('timeline') }}"
                                class="inline-flex items-center px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all duration-200 transform hover:-translate-y-0.5 shadow-md">
                                <i class="fas fa-home mr-2"></i>
                                Back to Timeline
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if ($notifications->hasPages())
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>

            <!-- Quick Actions -->
            {{-- @if ($notifications->count() > 0)
                <div class="mt-6 bg-primary-50 rounded-2xl p-6 border border-primary-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-primary-600 mr-3 text-lg"></i>
                            <p class="text-primary-800 font-medium">
                                You have {{ $unreadCount = auth()->user()->unreadNotifications->count() }} unread
                                notification{{ $unreadCount !== 1 ? 's' : '' }}
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <form action="{{ route('notifications.readAll') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors duration-200">
                                    <i class="fas fa-check-double mr-2"></i>
                                    Mark All as Read
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif --}}
        </div>
        </div>
    @endsection

    @push('styles')
        <style>
            /* Custom pagination styling */
            .pagination {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 0.5rem;
            }

            .pagination .page-item .page-link {
                padding: 0.5rem 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                color: #6b7280;
                transition: all 0.2s;
            }

            .pagination .page-item.active .page-link {
                background-color: #0ea5e9;
                border-color: #0ea5e9;
                color: white;
            }

            .pagination .page-item:not(.active) .page-link:hover {
                background-color: #f0f9ff;
                border-color: #0ea5e9;
                color: #0ea5e9;
            }

            /* Smooth transitions for notification items */
            .notification-item {
                transition: all 0.3s ease;
            }

            .notification-item:hover {
                transform: translateY(-2px);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Add smooth interactions
            document.addEventListener('DOMContentLoaded', function() {
                const notificationItems = document.querySelectorAll('.flex.items-start.space-x-4');

                notificationItems.forEach(item => {
                    item.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-2px)';
                    });

                    item.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0)';
                    });
                });

                // Mark as read with animation
                const markAsReadButtons = document.querySelectorAll('form[action*="notifications.read"] button');
                markAsReadButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const notificationItem = this.closest('.flex.items-start.space-x-4');
                        if (notificationItem) {
                            notificationItem.classList.remove('bg-primary-50', 'border-primary-200');
                            notificationItem.classList.add('bg-white', 'border-gray-200');
                        }
                    });
                });
            });
        </script>
    @endpush
