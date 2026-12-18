<div x-data="notificationComponent" class="relative inline-block">
    <!-- Bell Icon -->
    <button @click="isOpen = !isOpen" class="relative p-2 text-gray-700 hover:text-teal-600 transition">
        <i class="fas fa-bell text-xl"></i>
        <span x-show="unreadCount > 0" x-text="unreadCount"
              class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center">
        </span>
    </button>

    <!-- Dropdown -->
    <div x-show="isOpen" @click.away="isOpen = false"
         class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl overflow-hidden z-50 max-h-[500px]">

        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Notifications</h3>
            <button x-show="unreadCount > 0" @click="markAllAsRead()"
                    class="text-sm text-teal-600 hover:text-teal-700">
                Mark all as read
            </button>
        </div>

        <div class="overflow-y-auto max-h-80">
            <template x-for="notification in notifications" :key="notification.id">
                <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition cursor-pointer"
                     :class="notification.is_read ? '' : 'bg-blue-50'"
                     @click="markAsRead(notification.id)">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-bell text-teal-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800" x-text="notification.message"></p>
                            <p class="text-xs text-gray-500" x-text="notification.time_ago"></p>
                        </div>
                        <template x-if="!notification.is_read">
                            <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></span>
                        </template>
                    </div>
                </div>
            </template>
            <template x-if="notifications.length === 0">
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-3xl mb-2 block"></i>
                    <p>No notifications</p>
                </div>
            </template>
        </div>

        <div class="p-3 border-t border-gray-200 text-center">
            <a href="{{ route('user.notifications') }}" class="text-sm text-teal-600 hover:text-teal-700">
                View all notifications
            </a>
        </div>
    </div>
</div>

<script>
    function notificationComponent() {
        return {
            isOpen: false,
            notifications: [],
            unreadCount: 0,
            userId: {{ auth()->id() }},

            init() {
                this.loadNotifications();
                this.listenForNotifications();
            },

            loadNotifications() {
                fetch('{{ route('user.notifications.latest') }}')
                    .then(response => response.json())
                    .then(data => {
                        this.notifications = data.notifications || [];
                        this.unreadCount = data.unread_count || 0;
                    })
                    .catch(error => console.error('Error loading notifications:', error));
            },

            listenForNotifications() {
                if (typeof window.Echo !== 'undefined') {
                    window.Echo.private('user.' + this.userId)
                        .listen('.notification.new', (e) => {
                            this.notifications.unshift({
                                id: e.id,
                                message: e.message,
                                is_read: e.is_read || false,
                                time_ago: e.time_ago || 'Just now',
                            });
                            this.unreadCount++;
                            this.showToast(e.message);
                        });
                }
            },

            markAsRead(id) {
                fetch('{{ route('user.notifications.read', '') }}/' + id, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const notification = this.notifications.find(n => n.id === id);
                        if (notification) {
                            notification.is_read = true;
                            this.unreadCount--;
                        }
                    }
                })
                .catch(error => console.error('Error marking as read:', error));
            },

            markAllAsRead() {
                fetch('{{ route('user.notifications.mark-read') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.unreadCount = 0;
                        this.notifications.forEach(n => n.is_read = true);
                    }
                })
                .catch(error => console.error('Error marking notifications as read:', error));
            },

            showToast(message) {
                const existingToast = document.querySelector('.toast-message');
                if (existingToast) {
                    existingToast.remove();
                }

                const toast = document.createElement('div');
                toast.className = 'toast-message fixed bottom-4 right-4 bg-teal-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-up';
                toast.innerHTML = `
                    <div class="flex items-center gap-3">
                        <i class="fas fa-bell"></i>
                        <span>${message}</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 hover:text-gray-200">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 5000);
            }
        };
    }

    // Register with Alpine
    if (typeof document !== 'undefined') {
        document.addEventListener('alpine:init', function() {
            // Make sure Alpine is available
            if (typeof Alpine !== 'undefined') {
                Alpine.data('notificationComponent', notificationComponent);
            }
        });
    }

    // Fallback: register immediately if Alpine is already loaded
    if (typeof Alpine !== 'undefined') {
        Alpine.data('notificationComponent', notificationComponent);
    }
</script>

<style>
    .animate-slide-up {
        animation: slideUp 0.3s ease-out;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
