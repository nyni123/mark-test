@extends('layouts/contentNavbarLayout')

@section('title', 'Chat with Admin')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
@endsection

@section('page-style')
<style>
    .chat-container {
        height: calc(100vh - 340px);
        overflow-y: auto;
        padding: 1rem;
        background:rgba(158, 106, 254, 0.08);
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%237367f0' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
    }

    .chat-message-right {
        display: flex;
        flex-direction: row-reverse;
        align-items: flex-end;
        margin-bottom: 1rem;
    }
    .self-message-timestamp {
        padding-right: 10px;
    }

    .chat-message-left {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 12px;
    }

    .message-content {
        max-width: 60%;
        word-wrap: break-word;
        padding: 12px 16px;
        border-radius: 18px;
        position: relative;
    }

    .self-message {
        background-color: #b38bfe;
        color: #fff;
        border-top-right-radius: 4px;
        padding: 10px;
    }

    .other-message {
        background-color: #fff;
        color: #333;
        border-top-left-radius: 4px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .message-timestamp {
        font-size: 11px;
        color: #a900cb;
        margin-top: 4px;
    }

    .chat-header {
        padding: 1rem;
        border-bottom: 1px solid #eee;
        background-color: #fff;
    }

    .chat-footer {
        padding: 1rem;
        background-color: #fff;
        border-top: 1px solid #eee;
    }

    .message-input-container {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .message-input {
        min-height: 40px !important;
        max-height: 100px !important;
        resize: none !important;
        overflow-y: auto !important;
        line-height: 1.5 !important;
        padding-right: 40px !important;
    }

    .message-input:focus {
        border-color: #c3a3fe !important;
        box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.25);
    }

    .send-button {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background-color: #9055fd;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .send-button:hover {
        background-color: #5e50ee;
        transform: scale(1.05);
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
    }

    .sender-name {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .connection-status {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .connection-status.connected {
        background-color: #28c76f;
        color: white;
    }

    .connection-status.disconnected {
        background-color: #ea5455;
        color: white;
    }

    .chat-date-divider {
        text-align: center;
        margin: 1.5rem 0;
        position: relative;
    }

    .chat-date-divider::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 100%;
        height: 1px;
        background-color: #e1e1e1;
        z-index: 1;
    }

    .chat-date-divider span {
        background-color: #f8f9fa;
        padding: 0 1rem;
        color: #5f32b5;
        font-size: 12px;
        position: relative;
        z-index: 2;
    }

    /* Scrollbar Styling */
    .chat-container::-webkit-scrollbar {
        width: 6px;
    }

    .chat-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .chat-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .chat-container::-webkit-scrollbar-thumb:hover {
        background: #7367f0;
    }
    @media (max-width: 576px) {
        .mobile-navigation-container {
            display: block !important;
        }
    }
</style>
@endsection

@section('content')
<div class="card">
    <!-- Chat Header -->
    <div class="chat-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative">
                <img src="{{ asset('assets/img/avatars/1.png') }}" 
                     alt="Admin" 
                     class="user-avatar">
                <span class="position-absolute bottom-0 end-0 transform-translate-middle badge rounded-pill bg-success" 
                      style="width: 12px; height: 12px;"></span>
            </div>
            <div>
                <h6 class="mb-0">Chat with Admin</h6>
            </div>
        </div>
        <div id="connection-status" class="connection-status">
            Connecting...
        </div>
    </div>

    <!-- Chat Messages -->
    <div class="chat-container" id="chatMessages">
        <!-- Messages will be loaded here -->
    </div>

    <!-- Chat Footer -->
    <div class="chat-footer">
        <form id="messageForm" class="message-input-container">
            @csrf
            <textarea type="text" 
                    class="form-control message-input"
                    id="messageInput"
                    placeholder="Type your message here..."
                rows="1"></textarea>
            <button type="submit" class="send-button">
                <i class="mdi mdi-send"></i>
            </button>
        </form>
    </div>
</div>
<div class="mobile-navigation-container" style="display: none;">
    @include('content.creator.mobile-navigation')
</div>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
<!-- Remove the app.js reference that's causing the 404 error -->
<!-- <script src="{{ asset('js/app.js') }}"></script> -->
<script src="https://js.pusher.com/8.0/pusher.min.js"></script>
@endsection

@section('page-script')
<script>
const DEBUG = true;

let currentRoomId = @json($chatRoom->id);
let pusher = null;
let channel = null;
let presenceChannel = null;
let lastMessageId = 0;
let isInitialized = false;
let lastDateString = '';
let processedMessageIds = new Set();
let tempMessageCounter = 0;
let skipNextPusherMessage = false;
let unreadCount = 0;

// Initialize Pusher and subscribe to the channel
function initializePusher() {
    try {
        // Create Pusher instance with correct configuration
        const options = {
            cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
            forceTLS: true
        };
        
        pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
        
        // Subscribe to the channel - use the same format as admin-index.blade.php
        const channelName = `chat.${currentRoomId}`;
        channel = pusher.subscribe(channelName);
        
        // Debug successful subscription
        channel.bind('pusher:subscription_succeeded', () => {
            updateConnectionStatus(true);
        });
        
        // Listen for connection errors
        pusher.connection.bind('error', function(err) {
            updateConnectionStatus(false);
        });
        
        // Listen for the specific event name that Laravel broadcasts
        // Make sure this matches the event name used in admin-index.blade.php
        channel.bind('new.message', (data) => {
            // Skip this message if we just sent it ourselves
            if (skipNextPusherMessage && data.message.sender_id === {{ Auth::guard('campaigns_users')->id() ?? 'null' }}) {
                skipNextPusherMessage = false;
                return;
            }

            // Handle unread count if the message is from admin
            if (data.message.sender_type === 'admin') {
                handleUnreadMessage(data.message);
            }

            handleNewMessage(data);
        });
        
        // Also listen for the event name used in admin-index.blade.php
        channel.bind('new-message', (data) => {
            if (skipNextPusherMessage && data.message.sender_id === {{ Auth::guard('campaigns_users')->id() ?? 'null' }}) {
                skipNextPusherMessage = false;
                return;
            }
            
            // Handle unread count if the message is from admin
            if (data.message.sender_type === 'admin') {
                handleUnreadMessage(data.message);
            }
            
            handleNewMessage(data);
        });
        
        channel.bind_global((eventName, data) => {
            console.log(`Global event received: ${eventName}`, data);
        });
        
    } catch (error) {
        updateConnectionStatus(false);
    }
}
// Function to handle unread messages
function handleUnreadMessage(message) {
    if (message.sender_type === 'admin') {
        unreadCount++;
        
        updatePageTitle();
        
    }
}

// Function to update page title with unread count
function updatePageTitle() {
    const baseTitle = 'Chat with Admin';
    document.title = unreadCount > 0 ? `(${unreadCount}) ${baseTitle}` : baseTitle;
}

// Function to mark messages as read
function markMessagesAsRead() {
    console.log('unreadCount for markMessagesAsRead', unreadCount);
    
    console.log('Marking messages as read');
    
    fetch(`/creator/chat/${currentRoomId}/mark-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Messages marked as read:', data);
        
        // Reset unread count
        unreadCount = 0;
        updatePageTitle();
    })
    .catch(error => {
        console.error('Error marking messages as read:', error);
    });
}

function updateConnectionStatus(isConnected) {
    console.log('Updating connection status:', isConnected);
    const statusElement = document.getElementById('connection-status');
    if (statusElement) {
        statusElement.className = `connection-status ${isConnected ? 'connected' : 'disconnected'}`;
        statusElement.textContent = isConnected ? 'Connected' : 'Disconnected';
    }
}

async function handleMessageSubmit(e) {
    e.preventDefault();
    
    const messageInput = document.getElementById('messageInput');
    const message = messageInput.value.trim();
    
    console.log('Sending message:', {
        roomId: currentRoomId,
        messageLength: message.length,
        timestamp: new Date().toISOString()
    });

    if (!message) return;

    try {
        messageInput.value = '';
        
        const tempId = 'temp-' + Date.now() + '-' + (tempMessageCounter++);
        
        const tempMessage = {
            id: tempId,
            message: message,
            created_at: new Date().toISOString(),
            sender_id: {{ Auth::guard('campaigns_users')->id() ?? 'null' }}
        };
        
        appendMessage(tempMessage, true);
        scrollToBottom();
        
        skipNextPusherMessage = true;
        
        const response = await fetch(`/creator/chat/${currentRoomId}/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message })
        });

        const data = await response.json();
        console.log('Message send response:', {
            success: data.success,
            messageId: data.message?.id,
            timestamp: new Date().toISOString()
        });

        if (data.success) {
            if (data.message && data.message.id) {
                processedMessageIds.add(data.message.id);
            }
        }
    } catch (error) {
        console.error('Message send error:', {
            error: error,
            stack: error.stack
        });
    }
}

async function loadInitialMessages() {
    try {
        const response = await fetch(`/creator/chat/${currentRoomId}/messages`);
        const data = await response.json();
        
        const messageContainer = document.getElementById('chatMessages');
        messageContainer.innerHTML = ''; // Clear existing messages
        
        if (data.success && data.messages) {
            data.messages.forEach(message => {
                const isSelf = message.sender_id === {{ Auth::guard('campaigns_users')->id() }};
                appendMessage(message, isSelf);
            });
            
            if (data.messages.length > 0) {
                lastMessageId = Math.max(...data.messages.map(m => m.id));
            }
            
            scrollToBottom();
            
            // Mark messages as read when loading initial messages
            markMessagesAsRead();
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

function appendMessage(message, isSelf) {
    if (!message || !message.message) {
        console.error('Invalid message format:', message);
        return;
    }
    
    // Check if we've already processed this message ID
    if (message.id && processedMessageIds.has(message.id)) {
        console.log('Skipping duplicate message:', message.id);
        return;
    }
    
    if (message.id) {
        processedMessageIds.add(message.id);
        // console.log('Added message ID to processed set:', message.id);
    }

    const messageContainer = document.getElementById('chatMessages');
    if (!messageContainer) {
        console.error('Message container not found');
        return;
    }

    try {
        const messageDate = new Date(message.created_at);
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        
        // Format date for divider
        let dateString;
        if (messageDate.toDateString() === today.toDateString()) {
            dateString = 'Today';
        } else if (messageDate.toDateString() === yesterday.toDateString()) {
            dateString = 'Yesterday';
        } else {
            dateString = messageDate.toLocaleDateString('en-US', { 
                month: 'long', 
                day: 'numeric',
                year: 'numeric'
            });
        }

        // Only add date divider if it's different from the last one
        if (dateString !== lastDateString) {
            const divider = document.createElement('div');
            divider.className = 'chat-date-divider';
            divider.innerHTML = `<span>${dateString}</span>`;
            messageContainer.appendChild(divider);
            lastDateString = dateString;
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = isSelf ? 'chat-message-right' : 'chat-message-left';
        
        const time = messageDate.toLocaleString('en-US', { 
            hour: 'numeric', 
            minute: 'numeric',
            hour12: true 
        });
        
        const formattedMessage = message.message
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');

        messageDiv.innerHTML = `
            ${!isSelf ? `
                <img src="{{ asset('assets/img/avatars/1.png') }}" 
                     class="user-avatar"
                     alt="${message.sender?.name || 'User'}">
            ` : ''}
            <div class="message-content ${isSelf ? 'self-message' : 'other-message'}">
                ${!isSelf ? `
                    <!--<div class="sender-name">${message.sender?.name || 'User'}</div>-->
                ` : ''}
                <div>${formattedMessage}</div>
            </div>
            <div class="message-timestamp">
                <div class="${isSelf ? 'self-message-timestamp' : 'other-message-timestamp'}">
                    ${messageDate.toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}
                </div>
            </div>
        `;
        
        // if (DEBUG) console.log('✅ Message DOM element created successfully');
        messageContainer.appendChild(messageDiv);
        // if (DEBUG) console.log('✅ Message added to container');
    } catch (error) {
        console.error('Error in appendMessage:', error);
    }
}

function scrollToBottom() {
    const chatContainer = document.querySelector('.chat-container');
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
}

// Handle page visibility
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        // When page becomes visible, mark messages as read
        markMessagesAsRead();
    }
});

// Process incoming messages
function handleNewMessage(data) {
    // Extract the message from the data
    const message = data.message || data;
    
    // Validate message format
    if (!message || !message.message) {
        console.error('❌ Invalid message format:', message);
        return;
    }
    
    // Determine if the message is from the current user
    const isSelf = message.sender_id === {{ Auth::guard('campaigns_users')->id() ?? 'null' }};
    
    // Add message to the chat UI
    appendMessage(message, isSelf);
    
    // Scroll to the bottom of the chat
    scrollToBottom();
}

// Initialize chat when the page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing chat...');
    initializePusher();
    loadInitialMessages();
    
    // Set up message form submission
    const messageForm = document.getElementById('messageForm');
    if (messageForm) {
        messageForm.addEventListener('submit', handleMessageSubmit);
    }
    
    // Focus on chat when page loads
    document.getElementById('chatMessages').addEventListener('click', function() {
        markMessagesAsRead();
    });
    
    // Mark messages as read when user interacts with the chat
    document.getElementById('messageInput').addEventListener('focus', function() {
        markMessagesAsRead();
    });

    
    const messageInput = document.getElementById('messageInput');
        
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            const newHeight = Math.min(this.scrollHeight, 100);
            this.style.height = newHeight + 'px';
        });

        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                if (e.shiftKey) {
                    return;
                }
                
                e.preventDefault();
                
                if (this.value.trim()) {
                    document.getElementById('messageForm').dispatchEvent(new Event('submit'));
                }
            }
        });

        const originalObserver = messageForm.onsubmit;
        
        messageForm.onsubmit = function(e) {
            if (originalObserver) {
                originalObserver.call(this, e);
            }
            
            setTimeout(() => {
                messageInput.style.height = 'auto';
            }, 0);
        };
});

</script>
@endsection