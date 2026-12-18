@extends('layouts.admin')

@section('title', 'Notifications - Admin')

@section('content')
    <div class="container mx-auto px-6 py-8">
        <div class="gradient-bg rounded-2xl p-8 text-white mb-8">
            <h1 class="text-3xl font-bold mb-2">Notifications</h1>
            <p class="text-teal-100">Manage all your notifications</p>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            @if ($notifications->count() > 0)
                @foreach ($notifications as $notification)
                    <div
                        class="p-4 border-b border-gray-100 hover:bg-gray-50 transition {{ $notification->is_read ? '' : 'bg-blue-50' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-medium text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $notification->type ?? 'General')) }}
                                    </span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span
                                        class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                                    @if (!$notification->is_read)
                                        <span class="text-xs bg-blue-500 text-white px-2 py-0.5 rounded-full">New</span>
                                    @endif
                                </div>
                                <p class="text-gray-800 mt-1">{{ $notification->message }}</p>
                                @if (!$notification->is_read)
                                    <button onclick="markAsRead({{ $notification->id }})"
                                        class="text-xs text-teal-600 hover:underline mt-1">
                                        <i class="fas fa-check mr-1"></i> Mark as read
                                    </button>
                                @endif
                            </div>
                            <button onclick="deleteNotification({{ $notification->id }})"
                                class="text-gray-400 hover:text-red-500 ml-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
                <div class="p-4 border-t border-gray-200">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-4xl mb-3 block"></i>
                    <p>No notifications</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function markAsRead(id) {
            fetch('/admin/notifications/' + id + '/read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) location.reload();
                });
        }

        function deleteNotification(id) {
            if (!confirm('Delete this notification?')) return;
            fetch('/admin/notifications/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) location.reload();
                });
        }
    </script>
@endsection
