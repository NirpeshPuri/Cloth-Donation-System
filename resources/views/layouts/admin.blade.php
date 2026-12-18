{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background-color: #f0fdf4;
            color: #0f766e;
        }

        .sidebar-link.active {
            background-color: #0f766e;
            color: white;
        }

        /* Fix for gradient background visibility */
        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100">
    <!-- Top Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-shield text-teal-700 text-2xl"></i>
                    <span class="font-extrabold text-2xl text-teal-800">Admin Panel</span>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <i class="fas fa-bell text-gray-500 text-xl cursor-pointer hover:text-teal-600"></i>
                        <span
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                    </div>

                    <span class="text-gray-700">{{ Auth::guard('admin')->user()->name }}</span>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Main Content -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md">
            <div class="py-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.donations.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-gift w-5 mr-3"></i>
                    <span>Donations</span>
                </a>

                <a href="{{ route('admin.requests.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.requests.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-hand-holding-heart w-5 mr-3"></i>
                    <span>Requests</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.categories.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.money-donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition">
                    <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                    <span>Financial Donations</span>
                </a>

                <a href="{{ route('admin.inventory.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.inventory.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tshirt w-5 mr-3"></i>
                    <span>Inventory</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.reports.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    <span>Reports</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html> --}}





{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background-color: #f0fdf4;
            color: #0f766e;
        }

        .sidebar-link.active {
            background-color: #0f766e;
            color: white;
        }

        .toast-message {
            animation: slideUp 0.3s ease-out;
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            color: white;
            font-weight: 500;
            z-index: 9999;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            max-width: 400px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100">
    <!-- Top Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-shield text-teal-700 text-2xl"></i>
                    <span class="font-extrabold text-2xl text-teal-800">Admin Panel</span>
                </div>

                <div class="flex items-center space-x-4">
                    @auth('admin')
                        <!-- 🔔 NOTIFICATION BELL -->
                        <div x-data="{
                            isOpen: false,
                            notifications: [],
                            unreadCount: 0,
                            userId: {{ Auth::guard('admin')->id() ?? 0 }},
                            echoInstance: null,
                            isListening: false,

                            init() {
                                this.loadNotifications();
                                this.waitForEcho();
                            },

                            waitForEcho() {
                                let attempts = 0;
                                const maxAttempts = 15;
                                const checkEcho = setInterval(() => {
                                    attempts++;
                                    if (typeof window.Echo !== 'undefined' && window.Echo && typeof window.Echo.private === 'function') {
                                        clearInterval(checkEcho);
                                        this.listenForNotifications();
                                    } else if (attempts >= maxAttempts) {
                                        clearInterval(checkEcho);
                                    }
                                }, 500);
                            },

                            loadNotifications() {
                                fetch('/admin/notifications/latest')
                                    .then(response => response.json())
                                    .then(data => {
                                        this.notifications = data.notifications || [];
                                        this.unreadCount = data.unread_count || 0;
                                    })
                                    .catch(error => console.error('Error loading notifications:', error));
                            },

                            listenForNotifications() {
                                if (this.isListening) return;
                                if (typeof window.Echo === 'undefined' || typeof window.Echo.private !== 'function') return;

                                try {
                                    this.echoInstance = window.Echo.private('admin.' + this.userId)
                                        .listen('NewNotificationEvent', (e) => {
                                            this.notifications.unshift({
                                                id: e.id,
                                                message: e.message,
                                                is_read: false,
                                                time_ago: 'Just now',
                                                icon: 'fa-bell',
                                                color: '#6b7280',
                                            });
                                            this.unreadCount++;
                                            this.showToast(e.message);
                                        });
                                    this.isListening = true;
                                } catch (error) {
                                    console.error('Error setting up Echo listener:', error);
                                }
                            },

                            toggleDropdown() {
                                this.isOpen = !this.isOpen;
                            },

                            markAsRead(id) {
                                fetch('/admin/notifications/' + id + '/read', {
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

                            markAllRead() {
                                fetch('/admin/notifications/mark-all-read', {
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
                                    .catch(error => console.error('Error marking all as read:', error));
                            },

                            showToast(message) {
                                const existingToast = document.querySelector('.toast-message');
                                if (existingToast) existingToast.remove();

                                const toast = document.createElement('div');
                                toast.className = 'toast-message bg-teal-600 text-white px-6 py-3 rounded-lg shadow-lg';
                                toast.textContent = '🔔 ' + message;
                                document.body.appendChild(toast);
                                setTimeout(() => toast.remove(), 5000);
                            }
                        }" class="relative">
                            <button @click="isOpen = !isOpen"
                                class="relative p-2 text-gray-500 hover:text-teal-600 transition">
                                <i class="fas fa-bell text-xl"></i>
                                <span x-show="unreadCount > 0" x-text="unreadCount"
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5">
                                </span>
                            </button>

                            <div x-show="isOpen" @click.away="isOpen = false"
                                class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl overflow-hidden z-50 max-h-[500px]">
                                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                                    <h3 class="font-bold text-gray-800">Notifications</h3>
                                    <div class="flex items-center gap-2">
                                        <button x-show="unreadCount > 0" @click="markAllRead"
                                            class="text-xs text-teal-600 hover:text-teal-700">
                                            Mark all read
                                        </button>
                                        {{-- <a href="{{ route('admin.notifications.index') }}" class="text-xs text-blue-600 hover:text-blue-700">
                                        View all
                                    </a>
                                    </div>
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
                                                    <span
                                                        class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></span>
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
                                    {{-- <a href="{{ route('admin.notifications.index') }}" class="text-sm text-teal-600 hover:text-teal-700">
                                    View all notifications
                                </a>
                                </div>
                            </div>
                        </div>
                    @endauth

                    <span class="text-gray-700">{{ Auth::guard('admin')->user()->name }}</span>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Main Content -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md">
            <div class="py-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.donations.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-gift w-5 mr-3"></i>
                    <span>Donations</span>
                </a>

                <a href="{{ route('admin.requests.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.requests.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-hand-holding-heart w-5 mr-3"></i>
                    <span>Requests</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.categories.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.money-donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition">
                    <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                    <span>Financial Donations</span>
                </a>

                <a href="{{ route('admin.inventory.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.inventory.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tshirt w-5 mr-3"></i>
                    <span>Inventory</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.reports.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    <span>Reports</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>

</html> --}}


{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background-color: #f0fdf4;
            color: #0f766e;
        }

        .sidebar-link.active {
            background-color: #0f766e;
            color: white;
        }

        /* Fix for gradient background visibility */
        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100">
    <!-- Top Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-shield text-teal-700 text-2xl"></i>
                    <span class="font-extrabold text-2xl text-teal-800">Admin Panel</span>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <i class="fas fa-bell text-gray-500 text-xl cursor-pointer hover:text-teal-600"></i>
                        <span
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                    </div>

                    <span class="text-gray-700">{{ Auth::guard('admin')->user()->name }}</span>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Main Content -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md">
            <div class="py-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.donations.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-gift w-5 mr-3"></i>
                    <span>Donations</span>
                </a>

                <a href="{{ route('admin.requests.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.requests.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-hand-holding-heart w-5 mr-3"></i>
                    <span>Requests</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.categories.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.money-donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition">
                    <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                    <span>Financial Donations</span>
                </a>

                <a href="{{ route('admin.inventory.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.inventory.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tshirt w-5 mr-3"></i>
                    <span>Inventory</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.reports.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    <span>Reports</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html> --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f2b2d 0%, #1e4a4b 100%);
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background-color: #f0fdf4;
            color: #0f766e;
        }

        .sidebar-link.active {
            background-color: #0f766e;
            color: white;
        }

        .toast-message {
            animation: slideUp 0.3s ease-out;
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            color: white;
            font-weight: 500;
            z-index: 9999;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            max-width: 400px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100">
    <!-- Top Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-shield text-teal-700 text-2xl"></i>
                    <span class="font-extrabold text-2xl text-teal-800">Admin Panel</span>
                </div>

                <div class="flex items-center space-x-4">
                    @auth('admin')
                        <!-- 🔔 NOTIFICATION BELL -->
                        <div x-data="{
                            isOpen: false,
                            notifications: [],
                            unreadCount: 0,
                            userId: {{ Auth::guard('admin')->id() ?? 0 }},
                            echoInstance: null,
                            isListening: false,
                        
                            init() {
                                this.loadNotifications();
                                this.waitForEcho();
                            },
                        
                            waitForEcho() {
                                let attempts = 0;
                                const maxAttempts = 15;
                                const checkEcho = setInterval(() => {
                                    attempts++;
                                    if (typeof window.Echo !== 'undefined' && window.Echo && typeof window.Echo.private === 'function') {
                                        clearInterval(checkEcho);
                                        this.listenForNotifications();
                                    } else if (attempts >= maxAttempts) {
                                        clearInterval(checkEcho);
                                    }
                                }, 500);
                            },
                        
                            loadNotifications() {
                                fetch('/admin/notifications/latest')
                                    .then(response => response.json())
                                    .then(data => {
                                        this.notifications = data.notifications || [];
                                        this.unreadCount = data.unread_count || 0;
                                    })
                                    .catch(error => console.error('Error loading notifications:', error));
                            },
                        
                            listenForNotifications() {
                                if (this.isListening) return;
                                if (typeof window.Echo === 'undefined' || typeof window.Echo.private !== 'function') return;
                        
                                try {
                                    this.echoInstance = window.Echo.private('admin.' + this.userId)
                                        .listen('.notification.new', (e) => {
                                            const existing = this.notifications.find(notification => notification.id === e.id);
                        
                                            if (existing) {
                                                Object.assign(existing, {
                                                    message: e.message,
                                                    is_read: e.is_read,
                                                    time_ago: e.time_ago || 'Just now',
                                                });
                                            } else {
                                                this.notifications.unshift({
                                                    id: e.id,
                                                    message: e.message,
                                                    is_read: e.is_read,
                                                    time_ago: e.time_ago || 'Just now',
                                                    icon: 'fa-bell',
                                                    color: '#6b7280',
                                                });
                                            }
                        
                                            this.unreadCount = this.notifications.filter(notification => !notification.is_read).length;
                                            if (!e.is_read) this.showToast(e.message);
                                        });
                                    this.isListening = true;
                                } catch (error) {
                                    console.error('Error setting up Echo listener:', error);
                                }
                            },
                        
                            toggleDropdown() {
                                this.isOpen = !this.isOpen;
                            },
                        
                            markAsRead(id) {
                                fetch('/admin/notifications/' + id + '/read', {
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
                        
                            markAllRead() {
                                fetch('/admin/notifications/mark-all-read', {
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
                                    .catch(error => console.error('Error marking all as read:', error));
                            },
                        
                            showToast(message) {
                                const existingToast = document.querySelector('.toast-message');
                                if (existingToast) existingToast.remove();
                        
                                const toast = document.createElement('div');
                                toast.className = 'toast-message bg-teal-600 text-white px-6 py-3 rounded-lg shadow-lg';
                                toast.textContent = '🔔 ' + message;
                                document.body.appendChild(toast);
                                setTimeout(() => toast.remove(), 5000);
                            }
                        }" class="relative">
                            <button @click="isOpen = !isOpen"
                                class="relative p-2 text-gray-500 hover:text-teal-600 transition">
                                <i class="fas fa-bell text-xl"></i>
                                <span x-show="unreadCount > 0" x-text="unreadCount"
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5">
                                </span>
                            </button>

                            <div x-show="isOpen" @click.away="isOpen = false"
                                class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl overflow-hidden z-50 max-h-[500px]">
                                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                                    <h3 class="font-bold text-gray-800">Notifications</h3>
                                    <div class="flex items-center gap-2">
                                        <button x-show="unreadCount > 0" @click="markAllRead"
                                            class="text-xs text-teal-600 hover:text-teal-700">
                                            Mark all read
                                        </button>
                                        {{-- <a href="{{ route('admin.notifications.index') }}" class="text-xs text-blue-600 hover:text-blue-700">
                                        View all
                                    </a> --}}
                                    </div>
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
                                                    <span
                                                        class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></span>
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
                                    {{-- <a href="{{ route('admin.notifications.index') }}" class="text-sm text-teal-600 hover:text-teal-700">
                                    View all notifications
                                </a> --}}
                                </div>
                            </div>
                        </div>
                    @endauth

                    <span class="text-gray-700">{{ Auth::guard('admin')->user()->name }}</span>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Main Content -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md">
            <div class="py-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.donations.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-gift w-5 mr-3"></i>
                    <span>Donations</span>
                </a>

                <a href="{{ route('admin.requests.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.requests.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-hand-holding-heart w-5 mr-3"></i>
                    <span>Requests</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.categories.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.money-donations.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition">
                    <i class="fas fa-money-bill-wave w-5 mr-3"></i>
                    <span>Financial Donations</span>
                </a>

                <a href="{{ route('admin.inventory.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.inventory.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-tshirt w-5 mr-3"></i>
                    <span>Inventory</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    <span>Users</span>
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.reports.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    <span>Reports</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-600' : '' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>

</html>
