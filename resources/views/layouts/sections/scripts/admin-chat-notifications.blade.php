<script src="https://js.pusher.com/7.2/pusher.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let unreadCounts = {};
    let pusher = null;
    let processedMessageIds = new Set();
    
    function initializeNotifications() {
        try {
            @if(!Auth::guard('web')->check())
                console.log('Admin not authenticated, skipping notifications');
                return;
            @endif
            
            const options = {
                cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                forceTLS: true
            };
            
            pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
            
            // Fetch initial unread counts
            fetch('/chat/rooms')
                .then(response => response.json())
                .then(rooms => {
                    console.log('Fetched admin chat rooms:', rooms);
                    
                    rooms.rooms.forEach(room => {
                        unreadCounts[room.id] = room.unread_count || 0;
                    });
                    
                    // Subscribe to all rooms for message notifications
                    rooms.rooms.forEach(room => {
                        subscribeToRoom(room.id);
                    });
                    
                    // Also subscribe to the read status channel
                    subscribeToReadStatusChannel();

                    if (rooms.messages.length > 0 && Array.isArray(rooms.messages)) {
                        console.log("rooms.messages----------------if", rooms.messages);
                        const messages = rooms.messages;
                        for (let i = 0; i < messages.length; i++) {
                            const message = messages[i];
                            const roomId = message.chat_room_id;

                            console.log('roomId=============', roomId);
                            const dateTime = message.created_at ? new Date(message.created_at) : new Date();
                            updateAdminNotificationIndicator(message.sender_name, message.message, dateTime, roomId);
                        }
                    }
                    
                    updateTotalUnreadBadge();
                    
                })
                .catch(error => {
                    console.error('Error fetching admin chat rooms:', error);
                });
        } catch (error) {
            console.error('Error initializing admin notifications:', error);
        }
    }
    
    function subscribeToRoom(roomId) {
        const channelName = `chat.${roomId}`;
        const channel = pusher.subscribe(channelName);

        channel.bind('new.message', function(data) {
            handleNewMessage(data, roomId);
        });
    }
    
    function subscribeToReadStatusChannel() {
        // Subscribe to the read status channel for the current admin
        const channelName = `read-status.{{ Auth::id() }}`;
        const channel = pusher.subscribe(channelName);
        
        console.log(`Admin subscribed to read status channel: ${channelName}`);
        
        channel.bind('messages.read', function(data) {
            console.log('Messages read event received:', data);
            handleMessagesRead(data);
        });
    }
    
    function handleNewMessage(data, roomId) {
        const message = data.message;

        if (message.id && processedMessageIds.has(message.id)) {
            return;
        }
        
        if (message.id) {
            processedMessageIds.add(message.id);
        }
        
        // Only increment unread count if the message is from the creator
        if (message.sender_type === 'creator') {

            const senderName = message.sender.name || 'creator';
            const messageText = message.message || 'New message received';
            const timestamp = message.created_at ? new Date(message.created_at) : new Date();
            const roomId = message.chat_room_id;
            
            updateAdminNotificationIndicator(senderName, messageText, timestamp, roomId);

            // Check if we're on the chat page and have the current room ID
            const currentRoomId = window.currentRoomId;
            
            if (currentRoomId !== roomId) {
                unreadCounts[roomId] = (unreadCounts[roomId] || 0) + 1;
                updateTotalUnreadBadge();
            }
        }
    }
    
    function handleMessagesRead(data) {
        const roomId = data.roomId;
        
        console.log(`Messages marked as read in room ${roomId}`);
        
        // Update the unread count for this room
        unreadCounts[roomId] = 0;
        
        const notificationList = document.getElementById('adminNotificationsList');
        if (notificationList && data.roomId) {
            const notifications = notificationList.querySelectorAll('.dropdown-notifications-item');
            notifications.forEach(notification => {
                console.log("===================");
                const creatorNameElement = document.getElementById(`roomId-${roomId}`);
                if (creatorNameElement && creatorNameElement.textContent.includes(roomId)) {
                    notification.remove();
                }
            });
        }
        
        // Update the badge
        updateTotalUnreadBadge();
    }
    
    function updateTotalUnreadBadge() {
        console.log('Admin unreadCounts:', unreadCounts);
        const totalUnread = Object.values(unreadCounts).reduce((sum, count) => sum + count, 0);
        const adminNotificationIndicator = document.getElementById('adminNotificationIndicator');

        if (adminNotificationIndicator && totalUnread > 0) {
            adminNotificationIndicator.style.display="block";
        } else {
            adminNotificationIndicator.style.display="none";
        }
        
        console.log('Admin totalUnread:', totalUnread);
        
        const badge = document.getElementById('totalUnreadBadge');
        if (badge) {
            badge.textContent = totalUnread;
            badge.style.display = totalUnread > 0 ? 'inline-block' : 'none';
        }
    }
    
    // Make currentRoomId available globally
    window.setCurrentRoomId = function(roomId) {
        window.currentRoomId = roomId;
        console.log(`Set current room ID to ${roomId}`);
    };
    
    // Initialize notifications
    initializeNotifications();
});


function updateAdminNotificationIndicator(name, message, timestamp, roomId, isRead = false) {
    
    const badgeElement = document.getElementById('totalUnreadBadge');
    const notificationsList = document.getElementById('adminNotificationsList');
    
    if (!badgeElement || !notificationsList) {
        console.error('Required notification elements not found');
        return;
    }

    const notificationItem = document.createElement('li');
    notificationItem.className = `list-group-item list-group-item-action dropdown-notifications-item ${isRead ? 'marked-as-read' : ''} waves-effect`;
    
    // Format timestamp if it's a Date object
    const formattedTime = timestamp instanceof Date ?
        timestamp.toLocaleTimeString([], {day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : 
        timestamp;

    notificationItem.innerHTML = `
        <div class="d-flex">
            <div class="flex-shrink-0 me-3">
                <div class="avatar">
                    <span class="avatar-initial rounded-circle bg-label-primary">${name.charAt(0)}</span>
                </div>
            </div>
            <div class="flex-grow-1" id="roomId-${roomId}" onclick="openCreatorChat(${roomId}, '${name}')">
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
}

function openCreatorChat(roomId, creatorName) {
    const dropdownToggle = document.querySelector('.nav-link.dropdown-toggle');
    if (dropdownToggle) {
        const dropdown = bootstrap.Dropdown.getInstance(dropdownToggle);
        if (dropdown) {
            dropdown.hide();
        }
    }
    
    if (window.location.pathname.includes('/chat')) {
        if (window.selectChatRoom) {
            window.selectChatRoom(roomId, creatorName);
        } else {
            const userElement = document.querySelector(`.campaign-user[data-room-id="${roomId}"]`);
            if (userElement) {
                userElement.click();
            }
        }
    } else {
        window.location.href = `/chat?room=${roomId}&name=${encodeURIComponent(creatorName)}`;
    }
}
</script>