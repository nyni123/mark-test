<script src="https://js.pusher.com/7.2/pusher.min.js"></script>

<script>

// Chat notification system
document.addEventListener('DOMContentLoaded', function() {
    // Variables
    let pusher = null;
    let processedNotificationIds = new Set();
    
    // Helper Functions
    const getNotificationIcon = (type) => {
        const icons = {
            'message': 'mdi-message-text-outline',
            'content_submission': 'mdi-file-document-outline',
            'content_approved': 'mdi-thumb-up-outline',
            'content_rejected': 'mdi-thumb-down-outline',
            'payment_received': 'mdi-cash',
            'default': 'mdi-bell-outline'
        };
        return icons[type] || icons.default;
    };

    const formatTimeAgo = (date) => {
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);
        
        if (diffInSeconds < 60) return 'just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
        if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)}d ago`;
        
        return date.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric',
            year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
        });
    };

    const updateUnreadCount = () => {
        fetch('/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('totalUnreadBadgeForCreator');
                if (badge) {
                    badge.textContent = data.count;
                    document.getElementById('creatorNotificationIndicator').style.display = 
                        data.count > 0 ? 'block' : 'none';
                    
                    const viewAllBtn = document.getElementById('creator-view-all-notifications');
                    if (viewAllBtn) {
                        viewAllBtn.textContent = data.count > 0 ? 'View All Notifications' : 'No notifications';
                    }
                }
            })
            .catch(error => console.error('Error updating unread count:', error));
    };

    const markNotificationAsRead = async (id, type) => {
        try {
            const response = await fetch(`/notifications/${id}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    notificationType: type
                })
            });
            
            const data = await response.json();
            if (data.success) {
                // Remove the notification item
                const item = document.getElementById(`notification-${id}`);
                if (item) {
                    item.remove();
                }
                
                // Update unread count
                updateUnreadCount();
                
                // Check if all notifications are read
                const list = document.getElementById('notificationsList');
                if (list && list.children.length === 0) {
                    const indicator = document.getElementById('creatorNotificationIndicator');
                    if (indicator) {
                        indicator.style.display = 'none';
                    }
                }
                
                return true;
            }
            return false;
        } catch (error) {
            console.error('Error marking notification as read:', error);
            return false;
        }
    };

    const handleMessagesRead = (data) => {
        console.log('handleMessagesRead called with:', data);
        if (data.roomId) {
            const notifications = document.querySelectorAll(`[data-room-id="${data.roomId}"]`);
            notifications.forEach(notification => notification.remove());
            updateUnreadCount();
        }
    };

    const fetchExistingNotifications = () => {
        try {
            fetch('/notifications/unread')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const list = document.getElementById('notificationsList');
                        if (list) {
                            // Clear existing notifications
                            list.innerHTML = '';
                            
                            if (data.notifications.length === 0) {

                                const viewAllBtn = document.getElementById('creator-view-all-notifications');
                                if (viewAllBtn) {
                                    viewAllBtn.textContent = 'No notifications';
                                }
                            } else {
                               
                                const sortedNotifications = data.notifications.sort((a, b) => {
                                    return new Date(b.created_at) - new Date(a.created_at);
                                });

                                processedNotificationIds.clear();
                                
                                sortedNotifications.forEach(notification => {
                                    handleNewNotification(notification);
                                });
                                
                                // Show/hide "View All" button based on count
                                const viewAllBtn = document.getElementById('creator-view-all-notifications');
                                if (viewAllBtn) {
                                    viewAllBtn.textContent = 'View All Notifications';
                                }
                            }
                            
                            updateUnreadCount();
                        }
                    }
                });
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    };

    const handleExistingMessages = (room) => {
        if (room.messages && Array.isArray(room.messages)) {
            room.messages.forEach(message => {
                if (message.sender_type === 'admin' && !message.is_read) {
                    console.log('handleExistingMessages called with:', message);
                    handleNewChatMessage(message);
                }
            });
        }
    };

    function initializeCreatorNotifications() {
        try {
            @if(!Auth::guard('campaigns_users')->check())
                return;
            @endif

            const options = {
                cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                forceTLS: true,
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }
            };

            pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
            
            // Subscribe to notifications channel
            const channelName = `private-notifications.creator.{{ Auth::guard('campaigns_users')->id() }}`;
            const channel = pusher.subscribe(channelName);
            
            channel.bind('new.notification', data => handleNewNotification(data.notification));

            // Fetch chat room and initialize
            fetch('/creator/chat/room')
                .then(response => response.json())
                .then(data => {
                    if (data.room) {
                        subscribeToCreatorRoom(data.room.id);
                        handleExistingMessages(data.room);
                    }
                })
                .catch(error => console.error('Error fetching creator chat room:', error));

            // Fetch existing notifications
            fetchExistingNotifications();

        } catch (error) {
            console.error('Error initializing creator notifications:', error);
        }
    }

    function subscribeToCreatorRoom(roomId) {
        const channelName = `chat.${roomId}`;
        const channel = pusher.subscribe(channelName);

        channel.bind('new.message', data => {
            if (data.message?.sender_type === 'admin') {
                handleNewChatMessage(data.message);
            }
        });

        // Subscribe to read status channel
        pusher.subscribe(`read-status.{{ Auth::guard('campaigns_users')->id() }}`)
            .bind('messages.read', handleMessagesRead);
    }

    function handleNewNotification(notification) {
        if (!notification) return;
        
        const list = document.getElementById('notificationsList');
        if (!list) return;

        const item = document.createElement('li');
        item.id = `notification-${notification.id}`;
        item.className = 'dropdown-notifications-item';
        if (notification.room_id) {
            item.setAttribute('data-room-id', notification.room_id);
        }
        
        let rawMessage = notification.message;
        let safeMessage = rawMessage
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        let displayMessage = safeMessage;
        if (safeMessage.length > 100) {
            displayMessage = safeMessage.substring(0, 100) + '...';
        }

        const formattedMessage = displayMessage.replace(/\n/g, '<br>');

        item.innerHTML = `
            <div class="d-flex">
                <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                            <i class="mdi ${getNotificationIcon(notification.type)}"></i>
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 small">${notification.title}</h6>
                    <p class="mb-2 mt-2 small">${formattedMessage}</p>
                    <small class="text-muted">${formatTimeAgo(new Date(notification.created_at))}</small>
                </div>
            </div>
        `;

        console.log('notification.link', notification.link);
        if (notification.link) {
            item.style.cursor = 'pointer';
            item.addEventListener('click', async function() {
                // Check if it's a chat message
                if (notification.type === 'message') {
                    // Extract room ID from the notification ID (chat_1688 -> 1688)
                    const chatId = notification.id.replace('chat_', '');
                    // Only call the chat-specific mark as read endpoint
                    await fetch(`/creator/chat/${notification.room_id}/mark-read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                } else {
                    // For non-chat notifications, use the regular mark-as-read endpoint
                    await markNotificationAsRead(notification.id, notification.type);
                }
                window.location.href = notification.link;
            });
        }

        // Always append to the list in the correct order
        if (notification.created_at) {
            // Find the correct position to insert based on created_at
            const existingItems = Array.from(list.children);
            const insertIndex = existingItems.findIndex(existingItem => {
                const existingDate = existingItem.getAttribute('data-created-at');
                return new Date(notification.created_at) > new Date(existingDate);
            });

            // Add created_at as a data attribute
            item.setAttribute('data-created-at', notification.created_at);

            if (insertIndex === -1) {
                list.appendChild(item);
            } else {
                list.insertBefore(item, existingItems[insertIndex]);
            }
        } else {
            list.appendChild(item);
        }
        
        processedNotificationIds.add(notification.id);
        updateUnreadCount();
    }

    function handleNewChatMessage(message) {
        
        if(message.sender_type == 'admin'){
            title = 'Admin';
        }else{
            title = message.sender.name;
        }
        handleNewNotification({
            id: `chat_${message.id}`,
            room_id: message.chat_room_id,
            type: 'message',
            title: title,
            message: message.message,
            created_at: message.created_at,
            link: '/creator/chat'
        });
    }

    // Initialize notifications
    initializeCreatorNotifications();

    // Add click handler for mark all as read
    document.querySelector('.mark-all-read').addEventListener('click', function() {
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
                    // Clear all notifications from the list
                    const list = document.getElementById('notificationsList');
                    if (list) {
                        list.innerHTML = '';
                    }
                    
                    // Update badge count to 0
                    const badge = document.getElementById('totalUnreadBadgeForCreator');
                    if (badge) {
                        badge.textContent = '0';
                    }
                    
                    // Hide notification indicator
                    const indicator = document.getElementById('creatorNotificationIndicator');
                    if (indicator) {
                        indicator.style.display = 'none';
                    }
                }
            })
            .catch(error => {
                console.error('Error marking all notifications as read:', error);
            });
        });
    });

// Function to update notifications
function updateNotifications(name, message, timestamp, isRead = false) {
    console.log('updateNotifications called with:', {name, message, timestamp, isRead});
    
    // Get notification elements
    const badgeElement = document.getElementById('totalUnreadBadgeForCreator');
    const countElement = document.getElementById('notificationCount');
    const notificationsList = document.getElementById('notificationsList');
    
    if (!badgeElement || !notificationsList) {
        console.error('Required notification elements not found');
        return;
    }
    
    const totalUnread = parseInt(badgeElement.textContent) || 0;
    
    
    const notificationItem = document.createElement('li');
    notificationItem.className = `list-group-item list-group-item-action dropdown-notifications-item ${isRead ? 'marked-as-read' : ''} waves-effect`;
    
    // Format timestamp if it's a Date object
    const formattedTime = timestamp instanceof Date ? 
        timestamp.toLocaleTimeString([], {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : 
        timestamp;
    
    console.log('formattedTime', formattedTime);
    notificationItem.innerHTML = `
        <div class="d-flex">
            <div class="flex-shrink-0 me-3">
                <div class="avatar">
                    <span class="avatar-initial rounded-circle bg-label-primary">${name.charAt(0)}</span>
                </div>
            </div>
            <div class="flex-grow-1" onclick="window.location.href='/creator/chat'">
                <h6 class="mb-1 small">${name}</h6>
                <small class="mb-1 d-block text-body">${message}</small>
                <small class="text-muted">${formattedTime}</small>
            </div>
            <div class="flex-shrink-0 dropdown-notifications-actions">
                <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="ri-close-line"></span></a>
            </div>
        </div>
    `;
    
    if (notificationsList.firstChild) {
        notificationsList.insertBefore(notificationItem, notificationsList.firstChild);
    } else {
        notificationsList.appendChild(notificationItem);
    }
    
    const readButton = notificationItem.querySelector('.dropdown-notifications-read');
    if (readButton) {
        readButton.addEventListener('click', function() {
            notificationItem.classList.add('marked-as-read');
        });
    }
    
    const archiveButton = notificationItem.querySelector('.dropdown-notifications-archive');
    if (archiveButton) {
        archiveButton.addEventListener('click', function() {
            notificationItem.remove();
        });
    }
    
}
</script>