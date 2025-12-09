@extends('layouts.contentNavbarLayout')

@section('title', 'Notifications')

@if(auth('web')->check())
    @include('layouts.sections.scripts.general-notifications')
@elseif(auth('campaigns_users')->check())
    @include('layouts.sections.scripts.chat-notifications')
@endif

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Account /</span> Notifications
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">All Notifications</h5>
                    <span class="card-text" id="total-unread-notifications">Total Unread: {{ $notifications->count() }}</span>
                </div>
                <div class="card-body">
                    @if($notifications->count() > 0)
                        <div class="d-flex justify-content-end mb-3">
                            <button id="markAllAsRead" class="btn btn-primary btn-sm">
                                Mark All as Read
                            </button>
                        </div>
                        
                        <div class="list-group">
                            @foreach($notifications->sortByDesc('created_at') as $notification)
                                <div class="list-group-item list-group-item-action d-flex gap-3 py-3 {{ $notification->is_read ? 'bg-light' : '' }}"
                                     data-notification-id="{{ $notification->id }}">
                                    <div class="d-flex gap-2 w-100 justify-content-between">
                                        <div>
                                            <h6 class="mb-0">{{ $notification->title }}</h6>
                                            <p class="mb-0 opacity-75">{{ $notification->message }}</p>
                                            
                                            <small class="opacity-50 text-nowrap">
                                                @if($notification->sender_type === 'admin')
                                                    From: Admin
                                                @elseif($notification->sender_type === 'creator' && $notification->sender)
                                                    From: {{ $notification->sender->name }}
                                                @else
                                                    From: System
                                                @endif
                                            </small>
                                        </div>
                                        <div class="d-flex flex-column align-items-end">
                                            <small class="opacity-50 text-nowrap">{{ $notification->created_at->diffForHumans() }}</small>
                                            
                                            <div class="mt-2">
                                                @if(!$notification->is_read)
                                                    <button class="btn btn-sm btn-outline-primary mark-as-read" 
                                                            data-id="{{ $notification->id }}"
                                                            data-notification-type="{{ $notification->type }}"
                                                            data-room-id="{{ $notification->chat_room_id }}">
                                                        Mark as Read
                                                    </button>
                                                @endif

                                                @if(auth('web')->check())
                                                    <a href="{{ $notification->link ? $notification->link : '/chat?room=' . $notification->chat_room_id . '&name=' . urlencode($notification->sender->name) }}" class="btn btn-sm btn-primary">
                                                        View
                                                    </a>
                                                @endif

                                                @if(auth('campaigns_users')->check())
                                                    <a href="{{ $notification->link ? $notification->link : '/creator/chat' }}" class="btn btn-sm btn-primary">
                                                        View
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="mdi mdi-bell-off-outline mdi-48px text-muted mb-2"></i>
                            <h6 class="text-muted">No notifications yet</h6>
                            <p class="text-muted">When you receive notifications, they will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mark single notification as read
    document.querySelectorAll('.mark-as-read').forEach(button => {
        button.addEventListener('click', function() {
            const notificationId = this.getAttribute('data-id');
            const roomId = this.getAttribute('data-room-id');
            markAsRead(notificationId, this, roomId);
        });
    });
    
    // Mark all notifications as read
    document.getElementById('markAllAsRead')?.addEventListener('click', function() {
        markAllAsRead();
    });
    
    function markAsRead(id, button, roomId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/notifications/${id}/mark-as-read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                notificationType: button.getAttribute('data-notification-type')
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                const listItem = button.closest('.list-group-item');
                listItem.remove();
                const totalUnread = parseInt(document.getElementById('total-unread-notifications').textContent.split(':')[1]) || 0;
                document.getElementById('total-unread-notifications').textContent = 'Total Unread: ' + (totalUnread - 1);

                if (roomId) {
                window.Echo.private(`read-status.${roomId}`)
                    .whisper('messages.read', {
                        roomId: roomId,
                        notificationId: id
                });
            }
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
    }
    
    function markAllAsRead() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch('/notifications/mark-all-as-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                document.querySelectorAll('.list-group-item').forEach(item => {
                    item.classList.add('bg-light');
                });
                document.querySelectorAll('.mark-as-read').forEach(button => {
                    button.remove();
                });
            }
        })
        .catch(error => {
            console.error('Error marking all notifications as read:', error);
        });
    }
});
</script>
@endsection 