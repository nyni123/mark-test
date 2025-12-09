<script src="https://js.pusher.com/7.2/pusher.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('General notifications script loaded');
    
    // Variables
    let pusher = null;
    let processedNotificationIds = new Set();
    
    // Initialize Pusher and subscribe to notification channels
    function initializeGeneralNotifications() {
        try {
            console.log('Initializing general notifications');
            
            // Skip if user is not authenticated
            @if(!Auth::check() && !Auth::guard('campaigns_users')->check())
                console.log('User not authenticated, skipping notifications');
                return;
            @endif
            
            // Create Pusher instance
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

            
            console.log('Creating Pusher instance with options:', options);
            pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
            
            // Get user type and ID
            @if(Auth::guard('web')->check())
                const userType = 'admin';
                const userId = {{ Auth::id() }};
                const channelName = `private-notifications.${userType}.${userId}`;
                const indicatorId = 'adminNotificationIndicator';
                const badgeId = 'totalUnreadBadge';
                const listId = 'adminNotificationsList';
                subscribeToAllChatRooms();
            @elseif(Auth::guard('campaigns_users')->check())
                const userType = 'creator';
                const userId = {{ Auth::guard('campaigns_users')->id() }};
                const channelName = `private-notifications.${userType}.${userId}`;
                const indicatorId = 'creatorNotificationIndicator';
                const badgeId = 'totalUnreadBadgeForCreator';
                const listId = 'notificationsList';
            @endif
            
            console.log(`Subscribing to channel: ${channelName}`);
            const channel = pusher.subscribe(channelName);
            
            channel.bind('pusher:subscription_succeeded', function() {
                fetchExistingNotifications(indicatorId, badgeId, listId);
            });
            
            channel.bind('pusher:subscription_error', function(error) {
                console.error(`Error subscribing to ${channelName}:`, error);
            });
            
            channel.bind('new.notification', function(data) {
                console.log('New notification received:', data);
                const notification = data.notification;
                const list = document.getElementById(listId);
                
                if (list) {
                    const currentNotifications = list.querySelectorAll('.dropdown-notifications-item');
                    const currentCount = currentNotifications.length;

                    if (currentCount >= 5) {
                        fetchExistingNotifications(indicatorId, badgeId, listId);
                    } else {
                        const item = createNotificationItem(notification, badgeId);
                        
                        const noNotificationsMessage = list.querySelector('.text-muted')?.closest('.dropdown-notifications-item');
                        if (noNotificationsMessage) {
                            noNotificationsMessage.remove();
                        }
                        
                        if (list.firstChild) {
                            list.insertBefore(item, list.firstChild);
                        } else {
                            list.appendChild(item);
                        }
                    }
                    
                    debouncedUpdateUnreadCount(badgeId);
                }
            });

            channel.bind('messages.read', function(data) {
                console.log('Messages read:', data);
            });
        } catch (error) {
            console.error('Error initializing general notifications:', error);
        }
    }

    function subscribeToAllChatRooms() {
        fetch('/chat/rooms')
            .then(response => response.json())
            .then(data => {
                console.log('Fetched chat rooms:', data);
                if (data.rooms) {
                    data.rooms.forEach(room => {
                        subscribeToRoom(room.id);
                    });
                }
            })
            .catch(error => console.error('Error fetching chat rooms:', error));
    }

    function handleNewChatMessage(data) {
        if (!data.message || data.message.sender_type !== 'creator') return;

        console.log('`````````` data here', data);
        const notification = {
            id: `chat_${data.message.id}`,
            room_id: data.message.chat_room_id,
            type: 'message',
            title: data.message.sender.name,
            message: data.message.message,
            created_at: data.message.created_at,
            link: `/chat?room=${data.message.chat_room_id}&name=${encodeURIComponent(data.message.sender.name)}`,
            is_chat: true
        };

        handleNewNotification(notification, 'adminNotificationIndicator', 'totalUnreadBadge', 'adminNotificationsList', true);
    }


    function subscribeToRoom(roomId) {
        const channelName = `chat.${roomId}`;

        const channel = pusher.subscribe(channelName);

        channel.bind('pusher:subscription_succeeded', function() {
            console.log(`Successfully subscribed to ${channelName}`);
        });

        channel.bind('pusher:subscription_error', function(error) {
            console.error(`Error subscribing to ${channelName}:`, error);
        });

        channel.bind('new.message', function(data) {
            
            if (data.message && data.message.sender_type === 'creator') {
                const list = document.getElementById('adminNotificationsList');
                if (!list) return;

                const currentNotifications = list.querySelectorAll('.dropdown-notifications-item');
                const currentCount = currentNotifications.length;

                if (currentCount >= 5) {
                    fetchExistingNotifications('adminNotificationIndicator', 'totalUnreadBadge', 'adminNotificationsList');
                } else {
                    const notification = {
                        id: `chat_${data.message.id}`,
                        room_id: data.message.chat_room_id,
                        type: 'message',
                        title: data.message.sender ? data.message.sender.name : 'Creator',
                        message: data.message.message,
                        created_at: data.message.created_at,
                        link: `/chat?room=${data.message.chat_room_id}&name=${encodeURIComponent(data.message.sender.name)}`,
                        is_chat: true
                    };
                    const item = createNotificationItem(notification, 'totalUnreadBadge');
                    
                    // Insert at the beginning of the list
                    if (list.firstChild) {
                        list.insertBefore(item, list.firstChild);
                    } else {
                        list.appendChild(item);
                    }
                }
                
                // Update counts
                debouncedUpdateUnreadCount('totalUnreadBadge');
            }
        });

        // Subscribe to read status channel for the current user
        @if(Auth::guard('web')->check())
            const readStatusChannel = pusher.subscribe(`read-status.{{ Auth::id() }}`);
            console.log('Subscribing to read status channel:', `read-status.{{ Auth::id() }}`);
            
            readStatusChannel.bind('messages.read', function(data) {
                console.log('Messages read event received here:', data);
                handleMessagesRead(data);
            });
        @endif
    }

    function handleMessagesRead(data) {
        console.log('Handling read messages:', data);
        
        if (data.roomId) {
            // Remove notification items for the read messages
            const notificationsList = document.getElementById('adminNotificationsList');
            if (notificationsList) {
                const notifications = notificationsList.querySelectorAll(`[data-notification-id="room_id_${data.roomId}"]`);
                notifications.forEach(notification => {
                    notification.remove();
                });
                
                // Update the unread count
                @if(Auth::guard('web')->check())
                    updateUnreadCount('totalUnreadBadge');
                    
                    // Check if notifications list is empty
                    const remainingNotifications = notificationsList.querySelectorAll('.dropdown-notifications-item');
                    if (remainingNotifications.length === 0) {
                        const indicator = document.getElementById('adminNotificationIndicator');
                        if (indicator) {
                            indicator.style.display = 'none';
                        }
                    }
                @elseif(Auth::guard('campaigns_users')->check())
                    updateUnreadCount('totalUnreadBadgeForCreator');
                    
                    // Check if notifications list is empty
                    const remainingNotifications = notificationsList.querySelectorAll('.dropdown-notifications-item');
                    if (remainingNotifications.length === 0) {
                        const indicator = document.getElementById('creatorNotificationIndicator');
                        if (indicator) {
                            indicator.style.display = 'none';
                        }
                    }
                @endif
            }
        }
    }
    
    // Get notification icon and color based on type
    function getNotificationIconAndColor(type) {
        switch (type) {
            case 'content_submission':
                return { icon: 'mdi-file-document-outline', color: 'bg-light-primary' };
            case 'content_submission_confirmation':
                return { icon: 'mdi-check-circle-outline', color: 'bg-light-success' };
            case 'content_approved':
                return { icon: 'mdi-thumb-up-outline', color: 'bg-light-success' };
            case 'content_rejected':
                return { icon: 'mdi-thumb-down-outline', color: 'bg-light-danger' };
            case 'payment_received':
                return { icon: 'mdi-cash', color: 'bg-light-success' };
            case 'campaign_update':
                return { icon: 'mdi-bullhorn-outline', color: 'bg-light-info' };
            case 'message':
                return { icon: 'mdi-message-text-outline', color: 'bg-light-primary' };
            case 'deadline_reminder':
                return { icon: 'mdi-clock-alert-outline', color: 'bg-light-warning' };
            default:
                return { icon: 'mdi-bell-outline', color: 'bg-light-primary' };
        }
    }
    
    // Format notification message to highlight creator name
    function formatNotificationMessage(notification) {

        if (notification.type === 'content_submission' && notification.data && notification.data.creator_name) {
            // For content submission, highlight the creator name
            return `${notification.message || ''}`;
        }
        
        return notification.message;
    }
    
    // Add debounce function at the top
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Debounced version of updateUnreadCount
    const debouncedUpdateUnreadCount = debounce((badgeId) => {
        fetch('/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                const totalCount = data.count;
                
                // Update badge count
                const badge = document.getElementById(badgeId);
                if (badge) {
                    badge.textContent = totalCount;
                }
                
                // Update View All button visibility
                const viewAllBtn = document.getElementById('admin-view-all-notifications');
                if (viewAllBtn) {
                    viewAllBtn.textContent = totalCount > 0 ? 'View All Notifications' : 'No notifications';
                }
                
                // Update indicator visibility
                const indicator = document.getElementById('adminNotificationIndicator');
                if (indicator) {
                    indicator.style.display = totalCount > 0 ? 'inline-block' : 'none';
                }
            })
            .catch(error => {
                console.error('Error updating unread count:', error);
            });
    }, 300);

    // Handle new notification
    function handleNewNotification(notification, indicatorId, badgeId, listId, updateCount = true) {
        const list = document.getElementById(listId);
        if (!list) return;

        console.log('Handling notification:', notification);

        const noNotificationsMessage = list.querySelector('.text-muted')?.closest('.dropdown-notifications-item');
        if (noNotificationsMessage) {
            noNotificationsMessage.remove();
        }

        const existingNotification = document.getElementById(`notification-${notification.id}`);
        if (existingNotification) {
            console.log('Notification already exists:', notification.id);
            return;
        }

        const item = document.createElement('li');
        item.id = `notification-${notification.id}`;
        item.className = 'dropdown-notifications-item';
        if (notification.room_id) {
            item.setAttribute('data-room-id', notification.room_id);
            item.setAttribute('data-notification-id', `room_id_${notification.room_id}`);
        }
        item.setAttribute('data-created-at', notification.created_at);

        const { icon, color } = getNotificationIconAndColor(notification.type);
        const formattedMessage = formatNotificationMessage(notification);
        const timeAgo = formatTimeAgo(new Date(notification.created_at));
        
        item.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                        <span class="avatar-initial rounded-circle ${color}">
                            <i class="mdi ${icon} fs-4"></i>
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-semibold">${notification.title}</h6>
                    <p class="mb-1 small text-body">${formattedMessage}</p>
                    <small class="text-muted">${timeAgo}</small>
                </div>
            </div>
        `;

        const existingItems = Array.from(list.children);
        const insertIndex = existingItems.findIndex(existingItem => {
            const existingDate = existingItem.getAttribute('data-created-at');
            return new Date(notification.created_at) > new Date(existingDate);
        });

        if (insertIndex === -1) {
            list.appendChild(item);
        } else {
            list.insertBefore(item, existingItems[insertIndex]);
        }

        // Add click event handler
        if (notification.link) {
            item.style.cursor = 'pointer';
            item.addEventListener('click', async function(event) {
                if (event.target.closest('.dropdown-notifications-actions')) {
                    return;
                }

                try {
                    if (notification.type === 'message' || notification.is_chat) {
                        await fetch(`/chat/${notification.room_id}/mark-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                    } else {
                        await fetch(`/notifications/${notification.id}/mark-as-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                    }

                    item.remove();
                    updateUnreadCount(badgeId);
                    window.location.href = notification.link;
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            });
        }

        if (updateCount) {
            debouncedUpdateUnreadCount(badgeId);
        }
    }
    
    function updateViewAllButtonVisibility(listId) {
        fetch('/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                const totalCount = data.count;
                
                const viewAllBtn = document.getElementById('admin-view-all-notifications');
                if (viewAllBtn) {
                    viewAllBtn.textContent = totalCount > 0 ? 'View All Notifications' : 'No notifications1';
                }
                
                const badge = document.getElementById(listId === 'adminNotificationsList' ? 'totalUnreadBadge' : 'totalUnreadBadgeForCreator');
                if (badge) {
                    badge.textContent = totalCount;
                }
                
                // Update indicator visibility
                const indicator = document.getElementById(listId === 'adminNotificationsList' ? 'adminNotificationIndicator' : 'creatorNotificationIndicator');
                if (indicator) {
                    console.log('Updating indicator visibility 2');
                    indicator.style.display = totalCount > 0 ? 'inline-block' : 'none';
                }
            });
    }
    
    // Format time ago
    function formatTimeAgo(date) {
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);
        
        if (diffInSeconds < 60) {
            return 'just now';
        }
        
        const diffInMinutes = Math.floor(diffInSeconds / 60);
        if (diffInMinutes < 60) {
            return `${diffInMinutes}m ago`;
        }
        
        const diffInHours = Math.floor(diffInMinutes / 60);
        if (diffInHours < 24) {
            return `${diffInHours}h ago`;
        }
        
        const diffInDays = Math.floor(diffInHours / 24);
        if (diffInDays < 7) {
            return `${diffInDays}d ago`;
        }
        
        // For older notifications, show the date
        const options = { month: 'short', day: 'numeric' };
        if (date.getFullYear() !== now.getFullYear()) {
            options.year = 'numeric';
        }
        
        return date.toLocaleDateString('en-US', options);
    }
    
    // Fetch existing notifications
    function fetchExistingNotifications(indicatorId, badgeId, listId) {
        
        fetch('/notifications/unread')
            .then(response => response.json())
            .then(data => {
                
                if (data.success) {
                    const list = document.getElementById(listId);
                    if (!list) return;

                    // Clear existing notifications
                    list.innerHTML = '';
                    
                    if (!data.notifications || data.notifications.length === 0) {
                        // Hide "View All" button
                        const viewAllBtn = document.getElementById('admin-view-all-notifications');
                        if (viewAllBtn) {
                            viewAllBtn.textContent = 'No notifications';
                        }
                    } else {
                        
                        // Sort notifications by created_at in descending order
                        const sortedNotifications = data.notifications.sort((a, b) => {
                            return new Date(b.created_at) - new Date(a.created_at);
                        });
                        
                        // Process each notification
                        sortedNotifications.forEach(notification => {
                            const item = createNotificationItem(notification, badgeId);
                            list.appendChild(item);
                        });

                        const indicator = document.getElementById(indicatorId);
                        if (indicator) {
                            indicator.style.display = data.notifications.length > 0 ? 'inline-block' : 'none';
                        }
                        
                        // Update View All button visibility
                        const viewAllBtn = document.getElementById('admin-view-all-notifications');
                        if (viewAllBtn) {
                            viewAllBtn.textContent = data.notifications.length > 0 ? 'View All Notifications' : 'No notifications';
                        }
                    }
                    
                    // Update badge count
                    updateUnreadCount(badgeId);
                }
            })
            .catch(error => {
                console.error('Error fetching notifications:', error);
            });
    }
    
    function createNotificationItem(notification, badgeId) {
        const item = document.createElement('li');
        item.id = `notification-${notification.id}`;
        item.className = 'dropdown-notifications-item';
        if (notification.room_id) {
            item.setAttribute('data-room-id', notification.room_id);
            item.setAttribute('data-notification-id', `room_id_${notification.room_id}`);
        }
        item.setAttribute('data-created-at', notification.created_at);

        const { icon, color } = getNotificationIconAndColor(notification.type);
        const newMessage = formatNotificationMessage(notification);
        const timeAgo = formatTimeAgo(new Date(notification.created_at));
        
        let rawMessage = newMessage;
        let safeMessage = rawMessage
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        let displayMessage = safeMessage;
        if (safeMessage.length > 80) {
            displayMessage = safeMessage.substring(0, 80) + '...';
        }

        const formattedMessage = displayMessage.replace(/\n/g, '<br>');
            
        item.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                        <span class="avatar-initial rounded-circle ${color}">
                            <i class="mdi ${icon} fs-4"></i>
                        </span>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-semibold">${notification.title}</h6>
                    <p class="mb-1 small text-body">${formattedMessage}</p>
                    <small class="text-muted">${timeAgo}</small>
                </div>
            </div>
        `;

        // Add click event handler
        if (notification.link) {
            item.style.cursor = 'pointer';
            item.addEventListener('click', async function(event) {
                if (event.target.closest('.dropdown-notifications-actions')) {
                    return;
                }

                try {
                    if (notification.type === 'message' || notification.is_chat) {
                        await fetch(`/chat/${notification.room_id}/mark-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                    } else {
                        await fetch(`/notifications/${notification.id}/mark-as-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                    }

                    item.remove();
                    updateUnreadCount(badgeId);
                    window.location.href = notification.link;
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            });
        }

        return item;
    }
    
    // Update unread count badge
    function updateUnreadCount(badgeId, count = null) {
        
        if (count !== null) {
            // Use provided count

            console.log('count====', count);
          
            const badge = document.getElementById(badgeId);
            if (badge) {
                badge.textContent = count;
            } else {
                console.error(`Badge element not found: ${badgeId}`);
            }
        } else {
            // Fetch count from server
            fetch('/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    console.log('Fetched unread count:', data);
                    
                    const badge = document.getElementById(badgeId);
                    if (badge) {
                        badge.textContent = data.count;
                    } else {
                        console.error(`Badge element not found: ${badgeId}`);
                    }
                })
                .catch(error => {
                    console.error('Error fetching unread count:', error);
                });
        }
    }
    
    // Initialize notifications
    initializeGeneralNotifications();
    
    // Expose markNotificationAsRead function globally
    window.markNotificationAsRead = function(id) {
        console.log(`Marking notification as read: ${id}`);
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/notifications/${id}/mark-as-read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Mark as read response:', data);
            
            if (data.success) {
                // Update UI
                const item = document.getElementById(`notification-${id}`);
                if (item) {
                    item.classList.add('marked-as-read');
                }
                
                // Update badge count
                @if(Auth::guard('web')->check())
                    updateUnreadCount('totalUnreadBadge');
                @elseif(Auth::guard('campaigns_users')->check())
                    updateUnreadCount('totalUnreadBadgeForCreator');
                @endif
                
                // Check if all notifications are read
                const unreadCount = parseInt(document.getElementById('totalUnreadBadge')?.textContent || document.getElementById('totalUnreadBadgeForCreator')?.textContent || '0');
                if (unreadCount <= 1) { // 1 because we haven't updated the count yet
                    // Hide indicator
                    @if(Auth::guard('web')->check())
                        const indicator = document.getElementById('adminNotificationIndicator');
                    @elseif(Auth::guard('campaigns_users')->check())
                        const indicator = document.getElementById('creatorNotificationIndicator');
                    @endif
                    
                    if (indicator) {
                        indicator.style.display = 'none';
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
    };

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
                const list = document.getElementById('adminNotificationsList');
                if (list) {
                    list.innerHTML = '';
                }
                
                // Update badge count to 0
                const badge = document.getElementById('totalUnreadBadge');
                if (badge) {
                    badge.textContent = '0';
                }
                
                // Hide notification indicator
                const indicator = document.getElementById('adminNotificationIndicator');
                if (indicator) {
                    console.log('Hiding indicator 3');
                    indicator.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error marking all notifications as read:', error);
        });
    });
});
</script>