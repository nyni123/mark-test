@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard | Chat Room')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
@endsection

@section('page-style')
<style>
    /* Main Layout */
    .chat-wrapper {
        background: #f8f9fa;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
        max-height: 80vh;
    }

    /* Users List Styling */
    .users-container {
        background: #fff;
        border-right: 1px solid #edf2f9;
        height: 80vh;
        max-height: 80vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .user-search {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 1000;
        padding: 1.25rem;
        border-bottom: 1px solid #edf2f9;
    }

    .user-search input {
        border-radius: 10px;
        /* padding: 0.75rem 1.25rem; */
        border: 1px solid #e0e0e0;
        /* transition: all 0.3s ease; */
    }

    .user-search input:focus {
        border-color: #b38bfe !important;
        box-shadow: 0 0 0 0.2rem rgba(179, 139, 254, 0.25);
    }

    .campaign-users-list, .campaign-details-card{
        flex: 1;
        overflow-y: auto;
        scrollbar-width: thin;
        -ms-overflow-style: none;
    }

    .campaign-section {
        max-height: none;
        overflow: visible;
    }

    /* User Item Styling */
    .campaign-user {
        padding: 1rem;
        transition: all 0.3s ease;
        border-bottom: 1px solid #edf2f9;
        cursor: pointer;
    }

    .campaign-user:hover {
        background-color: #f8f9fa;
    }

    .campaign-user.active {
        background-color: #b38bfe;
    }

    .campaign-user.active * {
        color: #fff !important;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .user-info h6 {
        margin-bottom: 0.25rem;
        font-weight: 600;
        color: #5e5873;
    }

    .user-info small {
        color: #b9b9c3;
        font-size: 0.85rem;
    }

    /* Chat Area Styling */
    .card.h-100 {
        display: flex;
        flex-direction: column;
        height: 80vh !important;
        max-height: 80vh;
    }

    .chat-container {
        flex: 1;
        overflow-y: auto !important;
        padding: 1.5rem;
        background:rgba(158, 106, 254, 0.08);
        background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%237367f0' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        padding: 0.75rem 1rem;
        background: #fff;
        border-bottom: 1px solid #edf2f9;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        min-height: 60px;
    }

    .chat-header h5 {
        font-size: 1rem;
        margin-bottom: 2px;
    }

    .chat-header .user-avatar {
        width: 36px;
        height: 36px;
    }

    .chat-header .status-indicator {
        width: 8px;
        height: 8px;
    }

    .chat-header .empty-chat-state {
        min-height: auto;
        padding: 0;
    }

    .chat-header .empty-chat-state h5 {
        font-size: 1rem;
        margin: 0;
    }

    /* Message Styling */
    .chat-message-right {
        display: flex;
        flex-direction: row-reverse;
        align-items: flex-end;
        margin-bottom: 1.5rem;
        animation: fadeIn 0.3s ease;
    }

    .chat-message-left {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        gap: 12px;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message-content {
        max-width: 60%;
        word-wrap: break-word;
        padding: 12px 16px;
        border-radius: 12px;
        position: relative;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .self-message {
        background-color: #b38bfe;
        color: #fff;
        border-top-right-radius: 4px;
    }

    .other-message {
        background-color: #fff;
        color: #6e6b7b;
        border-top-left-radius: 4px;
    }

    .message-timestamp {
        font-size: 11px;
        color: rgb(16 16 16 / 70%);
        margin-top: 4px;
        text-align: right;
    }
    .self-message-timestamp {
        padding-right: 10px;
    }

    .other-message .message-timestamp {
        color: #b9b9c3;
    }

    .sender-name {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 4px;
        color: #b38bfe;
    }

    /* Input Area Styling */
    .chat-footer {
        padding: 1rem;
        background: #fff;
        border-top: 1px solid #edf2f9;
        box-shadow: 0 -2px 4px rgba(0,0,0,0.03);
        width: 100%;
    }

    #messageForm {
        display: flex;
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

    .message-input::-webkit-scrollbar {
        width: 4px !important;
    }

    .message-input::-webkit-scrollbar-track {
        background: #f1f1f1 !important;
    }

    .message-input::-webkit-scrollbar-thumb {
        background: #c1c1c1 !important;
        border-radius: 2px !important;
    }

    .message-input::-webkit-scrollbar-thumb:hover {
        background: #9056fd !important;
    }

    .btn-rounded-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin-left: 10px;
        flex-shrink: 0;
    }

    .campaign-users-list {
        flex: 1;
        overflow-y: auto;
    }

    /* Date Divider */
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
        background: #e1e1e1;
        z-index: 1;
    }

    .chat-date-divider span {
        background: #f8f9fa;
        padding: 0 1rem;
        color: #5f32b5;
        font-size: 0.875rem;
        position: relative;
        z-index: 2;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Scrollbar Styling */
    .chat-container::-webkit-scrollbar,
    .campaign-users-list::-webkit-scrollbar {
        width: 6px;
    }

    .chat-container::-webkit-scrollbar-track,
    .campaign-users-list::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .chat-container::-webkit-scrollbar-thumb,
    .campaign-users-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .chat-container::-webkit-scrollbar-thumb:hover,
    .campaign-users-list::-webkit-scrollbar-thumb:hover {
        background: #9056fd;
    }

    /* Status Indicators */
    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .status-online {
        background-color: #28c76f;
    }

    .status-offline {
        background-color: #ea5455;
    }

    /* Badge Styling */
    .badge-unread {
        position: absolute;
        top: -5px;
        right: 10px;
        background-color: #ea5455;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
    }

    .campaign-user.has-unread {
        background-color: rgba(115, 103, 240, 0.05);
    }

    /* Empty State */
    .empty-chat-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #b9b9c3;
    }

    .empty-chat-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #edf2f9;
    }

    .empty-chat-state p {
        font-size: 1rem;
        font-weight: 500;
    }

    @keyframes typingAnimation {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    /* Add these styles to your existing CSS */
    .campaign-user.no-chat {
        opacity: 0.9;
    }

    .campaign-user.no-chat:hover {
        opacity: 1;
    }

    /* Add these styles for the slide-in sidebar */
    .creator-details-sidebar {
        position: fixed;
        right: -400px; /* Start hidden */
        top: 0;
        width: 400px;
        height: 100vh;
        background: #fff;
        box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        transition: right 0.3s ease;
        z-index: 1040;
        overflow-y: auto;
    }

    .creator-details-sidebar.active {
        right: 0;
    }

    .sidebar-toggle {
        position: absolute;
        left: -40px;
        top: 50%;
        transform: translateY(-50%);
        background: #b38bfe;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 4px 0 0 4px;
        cursor: pointer;
        box-shadow: -2px 0 5px rgba(0,0,0,0.1);
    }

    .creator-details-content {
        padding: 20px;
    }

    .creator-campaigns {
        margin-bottom: 20px;
    }

    .campaign-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
        border: 1px solid #edf2f9;
    }

    .creator-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .creator-tag {
        background: #edf2f9;
        color: #5e5873;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.875rem;
    }

    /* Adjust main chat container when sidebar is open */
    .chat-wrapper.sidebar-open {
        margin-right: 400px;
        transition: margin-right 0.3s ease;
    }

    /* Add/modify these styles */
    .deliverable-card {
        background: #fff;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
        border: 1px solid #edf2f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .deliverable-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .deliverable-title {
        font-size: 1rem;
        font-weight: 500;
        color: #5e5873;
        margin-bottom: 4px;
    }

    .added-by {
        font-size: 0.75rem;
        color: #b9b9c3;
    }

    .status-badge.badge-warning {
        background: #FFB64D;
        color: #fff;
    }

    .status-badge.badge-info {
        background: #007bff;
        color: #fff;
    }

    .status-badge.badge-success {
        background: #28c76f;
        color: #fff;
    }

    .status-badge.badge-danger {
        background: #ea5455;
        color: #fff;
    }

    .deliverable-info {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 8px 24px;
        margin-bottom: 16px;
        align-items: center;
    }

    .info-label {
        color: #6e6b7b;
        font-size: 0.875rem;
    }

    .info-value {
        color: #5e5873;
        font-size: 0.875rem;
    }

    .budget-value {
        display: inline-flex;
        align-items: center;
        background: #FFF5CC;
        color: #FFB64D;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 500;
    }

    .budget-value i {
        margin-right: 4px;
    }

    /* Content Submissions Section */
    .content-submissions {
        margin-top: 16px;
    }

    .submission-card {
        background: #F8F8F8;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
    }

    .submission-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf2f9;
    }

    .submission-title {
        font-size: 0.875rem;
        font-weight: 500;
        color: #5e5873;
    }

    .submission-status {
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-changes_requested {
        background: #b38bfe;
        color: #fff;
    }
    .status-submitted{
        background: #ffb400;
        color: #fff;
    }

    .submission-details {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 8px 16px;
        margin-bottom: 16px;
    }

    .submission-label {
        color: #6e6b7b;
        font-size: 0.813rem;
    }

    .submission-value {
        color: #5e5873;
        font-size: 0.813rem;
    }

    .submission-image {
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
    }

    .submission-image img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    #loading-state {
        top: 50% !important;
        position: relative;
    }

    /* Add these new styles for enhanced submission design */
    .deliverable-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .submission-accordion {
        border: none;
        margin-top: 15px;
    }

    .submission-accordion .accordion-item {
        border: 1px solid #edf2f9;
        border-radius: 8px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .submission-accordion .accordion-button {
        padding: 15px 20px;
        background: #f8f9fa;
        font-weight: 500;
        color: #5e5873;
    }

    .submission-accordion .accordion-button:not(.collapsed) {
        background: #b38bfe;
        color: #fff;
    }

    .submission-accordion .accordion-button:focus {
        box-shadow: none;
        border-color: #b38bfe;
    }

    .submission-content {
        padding: 20px;
    }

    .submission-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .submission-image {
        border-radius: 8px;
        overflow: hidden;
        margin-top: 15px;
    }

    .submission-image img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    .history-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 500;
    }

    .status-pending {
        background: #ffe5d3;
        color: #ff7043;
    }

    .status-approved {
        background: #e0f7e4;
        color: #28c76f;
    }

    .status-changes {
        background: #fff1e3;
        color: #fdb528;
    }

    /* Accordion Styling */
    .accordion-item {
        border: 1px solid #edf2f9;
        border-radius: 8px;
        margin-bottom: 8px;
        overflow: hidden;
    }

    .accordion-button {
        padding: 12px 16px;
        background-color: #f8f9fa;
        border: none;
        font-weight: 500;
    }

    .accordion-button:not(.collapsed) {
        background-color: #b38bfe;
        color: #fff;
    }

    .accordion-button:not(.collapsed) .submission-status {
        background: #fff;
        color: #b38bfe;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: #b38bfe;
    }

    .accordion-body {
        padding: 16px;
        background: #fff;
    }

    .history-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .history-item:last-child {
        margin-bottom: 0;
    }

    .submission-history {
        border-top: 1px solid #edf2f9;
        padding-top: 16px;
    }

    .submission-history h6 {
        color: #5e5873;
        font-weight: 500;
    }

    /* Custom Accordion Styles */
    .custom-accordion {
        border: 1px solid #edf2f9;
        border-radius: 8px;
        margin-bottom: 8px;
        overflow: hidden;
    }

    .custom-accordion-header {
        padding: 12px 16px;
        background-color: #f8f9fa;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .custom-accordion.active .custom-accordion-header {
        background-color: #b38bfe;
        color: #fff;
    }

    .custom-accordion.active .custom-accordion-header .submission-status {
        background: #fff;
        color: #b38bfe;
    }

    .custom-accordion-content {
        display: none;
        background: #fff;
    }

    .custom-accordion.active .custom-accordion-content {
        display: block;
    }

    .custom-accordion-body {
        padding: 16px;
    }

    .campaign-details-card {
        transition: all 0.3s ease;
    }

    .empty-chat-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 300px;
        text-align: center;
        padding: 2rem;
    }

    .empty-chat-state i {
        color: #b38bfe;
        opacity: 0.7;
        margin-bottom: 1rem;
    }

    .empty-chat-state h5 {
        color: #5e5873;
        margin-bottom: 0.5rem;
    }

    .empty-chat-state p {
        color: #b9b9c3;
        max-width: 80%;
        margin: 0 auto;
    }

    @media (max-width: 768px) {
        #campaignSidebar {
            position: fixed;
            right: 0;
            top: 0;
            bottom: 0;
            width: 100%;
            max-width: 300px;
            z-index: 1040;
            background: #fff;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        #campaignSidebar:not(.d-none) {
            transform: translateX(0);
        }

        .campaign-details-card {
            height: 100vh !important;
            border-radius: 0;
        }

        #chatMainArea {
            width: 100% !important;
        }
    }

    /* Add smooth transitions */
    #campaignSidebar,
    #chatMainArea {
        transition: all 0.3s ease;
    }

    #loading-state {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(255, 255, 255, 0.9);
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 1;
    }

    .highlight-latest-submission {
        border: 1px solid #6f42c1;
        background-color: #f9f0ffb3;
        box-shadow: 0 0 10px rgba(111, 66, 193, 0.4);
        border-radius: 8px;
        padding: 8px;
        margin-bottom: 12px;
    }


</style>
@endsection

@section('content')
<div class="row g-4">
    <!-- Users List -->
    <div class="col-md-3">
        <div class="card h-100 users-container">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Campaign Users</h5>
            </div>
            
            <div class="user-search p-3">
                <div class="input-group">
                    <span class="input-group-text"><i class='mdi mdi-magnify'></i></span>
                    <input type="text" 
                           class="form-control" 
                           id="searchUser" 
                           placeholder="Search creators..."
                           autocomplete="off">
                </div>
            </div>

            <div class="campaign-users-list">
                @if(count($campaignUsers) > 0)
                    <div class="campaign-section">
                        @php
                            $allUsers = collect();
                            foreach($campaignUsers as $campaignName => $users) {
                                $allUsers = $allUsers->merge($users);
                            }
                            $sortedUsers = $allUsers->sortByDesc('last_message_time');
                        @endphp
                        
                        @foreach($sortedUsers as $user)
                            @php
                                $hasChat = isset($user->has_chat) ? $user->has_chat : false;
                                $unreadCount = isset($user->unread_count) ? $user->unread_count : 0;
                                $roomId = isset($user->room_id) ? $user->room_id : null;
                            @endphp
                            
                            <div class="campaign-user {{ $hasChat ? 'has-chat' : 'no-chat' }} {{ $unreadCount > 0 ? 'has-unread' : '' }}" 
                                data-user-id="{{ $user->id }}"
                                data-room-id="{{ $roomId }}"
                                data-user-name="{{ $user->name }}"
                                data-has-chat="{{ $hasChat ? 'true' : 'false' }}"
                                data-is-online="{{ $user->is_online ? 'true' : 'false' }}"
                                data-last-seen="{{ $user->last_seen_at }}"
                                data-unread-count="{{ $unreadCount }}"
                                data-search="{{ strtolower($user->name . ' ' . $user->email) }}"
                                data-last-message-time="{{ $user->last_message_time ?? '0' }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="position-relative">
                                            <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('assets/img/avatars/1.png') }}" 
                                                class="user-avatar me-3" 
                                                alt="{{ $user->name }}">
                                            @if($unreadCount > 0)
                                                <span class="badge-unread">{{ $unreadCount }}</span>
                                            @endif
                                        </div>
                                        <div class="user-info w-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-left">
                                                    <h6 class="mb-0">{{ $user->name }}</h6>
                                                </div>
                                                <div class="text-right">
                                                @if(isset($user->last_message_time))
                                                    <small class="text-muted ms-2">
                                                        {{ \Carbon\Carbon::parse($user->last_message_time)->diffForHumans() }}
                                                    </small>
                                                @endif
                                                </div>
                                            </div>
                                            
                                            <div class="d-flex align-items-center">
                                                <span class="status-indicator 
                                                    {{ $user->is_online ? 'status-online' : 'status-offline' }}">
                                                </span>
                                                <small class="text-truncate">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-chat-state">
                        <i class="mdi mdi-account-multiple-outline"></i>
                        <p>No creators found</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="col-md-9" id="chatMainArea">
        <div class="card h-100">
            <div class="chat-header d-flex justify-content-between align-items-center">
                <div id="currentChatUser" class="d-flex align-items-center">
                    <div class="empty-chat-state">
                        <h5 class="mb-0">Select a user to start chat</h5>
                    </div>
                </div>
            </div>

            <div class="chat-container" id="chatMessages">
                <!-- Messages will be loaded here -->
                <div class="empty-chat-state">
                    <i class="mdi mdi-message-outline"></i>
                    <p>Select a conversation or start a new one</p>
                </div>
            </div>

            <div class="chat-footer">
                <form id="messageForm" class="d-flex gap-3">
                    @csrf
                    <textarea type="text" 
                           id="messageInput" 
                           class="form-control message-input" 
                           placeholder="Type your message... (Shift+Enter for new line)"
                           disabled
                           rows="1"></textarea>
                    <button type="submit"
                            class="btn btn-primary btn-rounded-circle" 
                            disabled>
                        <i class="mdi mdi-send"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-3 d-none" id="campaignSidebar">
        <div class="card h-100 overflow-auto campaign-details-card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Campaigns</h5>
                
            </div>
            <div id="loading-state" class="loading-state text-center" style="display: none;">
                <div class="text-primary spinner-border-sm me-2 fs-5">
                    <span class="spinner-border spinner-border-sm me-2 text-primary"></span>
                    Loading Deliverables...
                </div>
            </div>
            <div class="card-body">
                <div id="campaignsList"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('vendor-script')
<script src="https://js.pusher.com/8.0/pusher.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

@endsection

@section('page-script')
<script>
    window.chatConfig = {
        pusherKey: '{{ env('PUSHER_APP_KEY') }}',
        pusherCluster: '{{ env('PUSHER_APP_CLUSTER') }}',
        csrfToken: '{{ csrf_token() }}',
        userId: {{ Auth::id() }},
        routes: {
            createRoom: '{{ route("chat.create-room") }}',
            messages: '/chat/{roomId}/messages'
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        // Move all variable declarations to the top
        let processedMessageIds = new Set();
        let tempMessageCounter = 0;
        let pendingMessages = new Map();
        let currentRoomId = null;
        let lastDateString = null;
        let unreadCounts = {};
        let pusher = null;
        let channel = null;
        let previousRoomId = null;
        let subscribedChannels = new Map();

        const searchInput = document.getElementById('searchUser');
        const users = document.querySelectorAll('.campaign-user');
        const campaignSections = document.querySelectorAll('.campaign-section');

        // Debug: Log all users and their chat status
        users.forEach(user => {
            const userId = user.getAttribute('data-user-id');
            const userName = user.getAttribute('data-user-name');
            const hasChat = user.getAttribute('data-has-chat');
            const roomId = user.getAttribute('data-room-id');
            console.log(`User: ${userName} (${userId}), Has Chat: ${hasChat}, Room ID: ${roomId}`);
        });

        
        // Function to filter users
        function filterUsers() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            let visibleUsersCount = 0;
            
            // Process all users
            users.forEach(user => {
                const searchData = user.getAttribute('data-search');
                const hasChat = user.getAttribute('data-has-chat') === 'true';

                const shouldShow = searchTerm === '' ? hasChat : searchData.includes(searchTerm);
                
                user.style.display = shouldShow ? '' : 'none';
                
                if (shouldShow) {
                    visibleUsersCount++;
                }
                
            });
            
            // Then, update campaign sections visibility
            campaignSections.forEach(section => {
                const campaignName = section.getAttribute('data-campaign');
                const visibleUsers = Array.from(section.querySelectorAll('.campaign-user'))
                    .some(user => user.style.display !== 'none');
                
                section.style.display = visibleUsers ? '' : 'none';
                console.log(`Campaign ${campaignName}: visible=${visibleUsers}`);
            });

        }

        // Make sure the search input event listener is properly set up
        searchInput.addEventListener('input', filterUsers);

        // Call filterUsers initially to set up the correct state
        filterUsers();

        // Add these variables at the top of your script where other variables are defined
        let totalUnreadCounttest = 0;

        function initializeUnreadCounts() {
        // Initialize chat unread counts
        document.querySelectorAll('.campaign-user').forEach(user => {
            const roomId = user.getAttribute('data-room-id');
            if (roomId) {
                const unreadCount = parseInt(user.getAttribute('data-unread-count') || '0');
                unreadCounts[roomId] = unreadCount;
            }
        });
        
        updateTotalUnreadBadge();
    }
        // Initialize unread counts
        initializeUnreadCounts();
        
        // Setup Pusher for all rooms
        setupGlobalPusher();

        // Handle user click with new chat functionality
        users.forEach(item => {
            item.addEventListener('click', async function() {
                try {
                    const userId = this.getAttribute('data-user-id');
                    const userName = this.getAttribute('data-user-name');
                    const roomId = this.getAttribute('data-room-id');
                    const isOnline = this.getAttribute('data-is-online') === 'true';

                    if (!userId || !userName) {
                        throw new Error('Invalid user data');
                    }

                    // Visual feedback
                    document.querySelectorAll('.campaign-user').forEach(u => u.classList.remove('active'));
                    this.classList.add('active');

                    // If we already have a room ID and it's the same as the current one, just focus on input
                    if (roomId && roomId === currentRoomId) {
                        document.getElementById('messageInput').focus();
                        return;
                    }

                    // Loading state
                    document.getElementById('currentChatUser').innerHTML = `
                        <h5 class="mb-0">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Connecting with ${userName}...
                        </h5>
                    `;

                    // Enable chat interface
                    const messageInput = document.getElementById('messageInput');
                    const sendButton = document.getElementById('messageForm').querySelector('button');
                    messageInput.disabled = false;
                    sendButton.disabled = false;

                    // Clear existing messages for new chat
                    document.getElementById('chatMessages').innerHTML = '';
                    
                    // Reset date tracking for new chat
                    lastDateString = null;
                    
                    // Reset processed message IDs when switching chats
                    processedMessageIds.clear();

                    // If we already have a room ID, use it directly
                    if (roomId) {
                        console.log('Using existing room ID:', roomId);
                        initializeChat(roomId, userName, isOnline);
                        return;
                    }

                    console.log('Creating new room for user:', userId);
                    const response = await fetch('{{ route("chat.create-room") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ id: userId })
                    });

                    if (!response.ok) {
                        throw new Error('Failed to create chat room');
                    }

                    const data = await response.json();
                    console.log('Room creation response:', data);

                    if (data.success && data.room) {
                        // Update the room ID attribute on the user element
                        this.setAttribute('data-room-id', data.room.id);
                        initializeChat(data.room.id, userName, data.room.is_online);

                    } else {
                        throw new Error(data.error || 'Failed to initialize chat');
                    }

                } catch (error) {
                    console.error('Chat error:', error);
                    document.getElementById('currentChatUser').innerHTML = `
                        <h5 class="mb-0 text-danger">
                            <i class="bx bx-error-circle me-2"></i>
                            Error: ${error.message}
                        </h5>
                    `;
                }
            });
        });

        function initializeChat(roomId, userName, isOnline) {
            console.log('Initializing chat for room:', roomId);
            
            // Store previous room ID
            previousRoomId = currentRoomId;
            currentRoomId = roomId;
            
            if (previousRoomId) {
                subscribeToRoom(previousRoomId);
            }
            subscribeToRoom(currentRoomId);
            
            // Reset variables for new chat
            processedMessageIds.clear();
            lastDateString = null;

            // Get user element to access last seen time
            const userElement = document.querySelector(`[data-room-id="${roomId}"]`);
            const lastSeen = userElement ? userElement.getAttribute('data-last-seen') : null;
            
            // Format last seen time
            let lastSeenText = '';
            if (!isOnline && lastSeen) {
                const lastSeenDate = new Date(lastSeen);
                const now = new Date();
                const diffMinutes = Math.floor((now - lastSeenDate) / (1000 * 60));
                
                if (diffMinutes < 60) {
                    lastSeenText = `Last seen ${diffMinutes} minutes ago`;
                } else if (diffMinutes < 1440) {
                    const hours = Math.floor(diffMinutes / 60);
                    lastSeenText = `Last seen ${hours} hours ago`;
                } else {
                    lastSeenText = `Last seen ${lastSeenDate.toLocaleDateString()} at ${lastSeenDate.toLocaleTimeString()}`;
                }
            }
            
            // Update chat header with user info
            document.getElementById('currentChatUser').innerHTML = `
                <div class="d-flex align-items-center">
                    <img src="{{ isset($user->profile_image) ? asset('storage/' . $user->profile_image) : asset('assets/img/avatars/1.png') }}" 
                         class="user-avatar me-3" 
                         alt="${userName}">
                    <div>
                        <h5 class="mb-0">${userName}</h5>
                        <div class="d-flex align-items-center">
                             <span class="status-indicator ${isOnline ? 'status-online' : 'status-offline'}"></span>
                            <small>${isOnline ? 'Online' : lastSeenText || 'Offline'}</small>

                        </div>
                    </div>
                </div>
            `;
            
            // Enable input and button
            const messageInput = document.getElementById('messageInput');
            const sendButton = document.getElementById('messageForm').querySelector('button');
            messageInput.disabled = false;
            sendButton.disabled = false;

            // Clear existing messages
            document.getElementById('chatMessages').innerHTML = `
                <div class="text-center p-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading messages...</p>
                </div>
            `;

            // Load existing messages
            loadMessages(roomId).then(() => {
                markMessagesAsReadAndUpdateNotifications(roomId);
            });
            
            // Show campaign sidebar and start loading
            toggleCampaignSidebar(true);
            
            // Load creator details
            loadCreatorDetails(roomId);
            
            // Focus on message input
            messageInput.focus();
        }

        function markMessagesAsReadAndUpdateNotifications(roomId) {
            console.log(`Marking messages as read and updating notifications for room ${roomId}`);
            
            fetch(`/chat/${roomId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Messages marked as read:', data);
                
                updateUnreadCount(roomId, 0);

                const notificationsList = document.getElementById('adminNotificationsList');


                if (notificationsList) {
                    // const chatNotifications = notificationsList.querySelectorAll(`[notification-room_id_${roomId}"]`);
                    const chatNotifications = notificationsList.querySelectorAll(`[data-notification-id="room_id_${roomId}"]`);

                    chatNotifications.forEach(notification => notification.remove());
                }
                
                fetch('/notifications/unread-count')
                    .then(response => response.json())
                    .then(countData => {
                        if (countData.success) {
                            totalUnreadCounttest = countData.count;
                            const badge = document.getElementById('totalUnreadBadge');
                            if (badge) {
                                badge.textContent = countData.count;
                                badge.style.display = countData.count > 0 ? 'inline-block' : 'none';
                            }
                            
                            const indicator = document.getElementById('adminNotificationIndicator');
                            if (indicator && countData.count === 0) {
                                indicator.style.display = 'none';
                            }
                        }
                    })
                .catch(error => console.error('Error updating unread count:', error));
            })
            .catch(error => {
                console.error('Error marking messages as read:', error);
            });
        }

        function loadMessages(roomId) {
            return new Promise((resolve, reject) => {
                fetch(`/chat/${roomId}/messages`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Messages loaded:', data);
                        const chatMessages = document.getElementById('chatMessages');
                        chatMessages.innerHTML = '';
                        
                        if (data.success && data.messages && data.messages.length > 0) {
                            data.messages.forEach(message => {
                                appendMessage(message, message.sender_id === {{ Auth::id() }});
                            });
                        } else {
                            // Show welcome message for new chat
                            chatMessages.innerHTML = `
                                <div class="text-center text-muted p-3">
                                    <p>Start a new conversation!</p>
                                </div>
                            `;
                        }
                        scrollToBottom();
                        resolve();
                    })
                    .catch(error => {
                        console.error('Error loading messages:', error);
                        reject(error);
                    });
            });
        }

        // Handle message form submission
        document.getElementById('messageForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            if (!currentRoomId) return;

            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            
            if (!message) return;

            try {
                // Clear input immediately for better UX
                messageInput.value = '';
                
                // Create a unique temp ID
                const tempId = 'temp-' + Date.now() + '-' + (tempMessageCounter++);
                
                // Create a temporary message object for immediate display
                const tempMessage = {
                    id: tempId,
                    message: message,
                    created_at: new Date().toISOString(),
                    sender_id: {{ Auth::id() }}
                };
                
                // Add to pending messages map
                pendingMessages.set(message, tempId);
                
                // Show message immediately
                appendMessage(tempMessage, true);
                scrollToBottom();
                
                // Send to server
                const response = await fetch(`/chat/${currentRoomId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                
                // Store the real message ID and map it to our temp ID
                if (data.success && data.message && data.message.id) {
                    processedMessageIds.add(data.message.id);
                    
                    // Remove from pending messages
                    pendingMessages.delete(message);
                }
            } catch (error) {
                console.error('Error sending message:', error);
            }
        });

        function appendMessage(message, isSelf) {
            if (!message || !message.message) {
                console.log('Invalid message format:', message);
                return;
            }
            
            // Only skip if it's our own message that we've already processed
            if (isSelf && message.id && !message.id.toString().startsWith('temp') && processedMessageIds.has(message.id)) {
                console.log('Skipping duplicate message:', message.id);
                return;
            }
            
            // Add message ID to processed set if it's not a temp ID
            if (message.id && !message.id.toString().startsWith('temp')) {
                processedMessageIds.add(message.id);
            }
            
            const chatMessages = document.getElementById('chatMessages');
            
            // Clear empty state if it exists
            const emptyState = chatMessages.querySelector('.empty-chat-state');
            if (emptyState) {
                emptyState.remove();
            }
            
            const messageDate = new Date(message.created_at);
            
            // Check if we need to add a date divider
            const today = new Date();
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            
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
                const dividerHtml = `
                    <div class="chat-date-divider">
                        <span>${dateString}</span>
                    </div>
                `;
                chatMessages.insertAdjacentHTML('beforeend', dividerHtml);
                lastDateString = dateString;
            }

            const formattedMessage = message.message
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');
            
            const messageHtml = `
                <div class="chat-message-${isSelf ? 'right' : 'left'}" data-message-id="${message.id || 'temp'}">
                    ${!isSelf ? `
                        <img src="${message.sender?.profile_image || '{{ asset('assets/img/avatars/1.png') }}'}" 
                             class="user-avatar" 
                             alt="${message.sender?.name || 'User'}">
                    ` : ''}
                    <div class="message-content ${isSelf ? 'self-message' : 'other-message'}">
                        <!--${!isSelf ? `<div class="sender-name">${message.sender?.name || 'User'}</div>` : ''}-->
                        <div>${formattedMessage}</div>
                        
                    </div>
                    <div class="message-timestamp">
                        <div class="${isSelf ? 'self-message-timestamp' : 'other-message-timestamp'}">
                            ${messageDate.toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}
                        </div>
                    </div>
                </div>
            `;
            
            chatMessages.insertAdjacentHTML('beforeend', messageHtml);
        }

        function scrollToBottom() {
            const chatContainer = document.querySelector('.chat-container');
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function setupPusher(roomId) {
            try {
                // Unsubscribe from previous channel if it exists
                if (channel) {
                    channel.unsubscribe();
                    channel = null;
                }

                // Create Pusher instance if it doesn't exist
                if (!pusher) {
                    const options = {
                        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                        forceTLS: true
                    };
                    
                    pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
                }

                // Subscribe to the new channel
                const channelName = `chat.${roomId}`;
                channel = pusher.subscribe(channelName);
                
                // Listen for the specific event name that Laravel broadcasts
                channel.bind('new.message', function(data) {
                    handlePusherMessage(data);
                });
                
                // Also listen for the event name without the dot
                // channel.bind('new-message', function(data) {
                //     handlePusherMessage(data);
                // });



            } catch (error) {
                console.error('Error setting up Pusher:', error);
            }
        }

        // Function to mark messages as read
        function markMessagesAsRead(roomId) {
            console.log(`Marking messages as read for room ${roomId}`);
            
            if (!pusher) {
                const options = {
                    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                    forceTLS: true
                };

                pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
            }

            fetch(`/chat/${roomId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Messages marked as read:', data);
                
                updateUnreadCount(roomId, 0);

            })
            .catch(error => {
                console.error('Error marking messages as read:', error);
            });
        }

        // Function to update unread count
        function updateUnreadCount(roomId, count) {
            console.log(`Updating unread count for room ${roomId} to ${count}`);
               

            // Store the count
            unreadCounts[roomId] = count;
            
            // Find the user element
            const userElement = document.querySelector(`.campaign-user[data-room-id="${roomId}"]`);
            if (!userElement) {
                console.warn(`User element not found for room ${roomId}`);
                return;
            }
            
            // Update the data attribute
            userElement.setAttribute('data-unread-count', count);
            
            // Toggle the has-unread class
            if (count > 0) {
                userElement.classList.add('has-unread');
            } else {
                userElement.classList.remove('has-unread');
            }
            
            // Find or create the badge
            let badge = userElement.querySelector('.badge-unread');
            
            if (count > 0) {
                if (!badge) {
                    // Create badge if it doesn't exist
                    const avatarContainer = userElement.querySelector('.position-relative');
                    if (avatarContainer) {
                        badge = document.createElement('span');
                        badge.className = 'badge-unread';
                        avatarContainer.appendChild(badge);
                    }
                }
                
                if (badge) {
                    badge.textContent = count;
                    badge.style.display = 'flex';
                }
            } else {
                // Hide badge if count is 0
                if (badge) {
                    badge.style.display = 'none';
                }
            }
            
            // Update total unread count
            updateTotalUnreadBadge();
        }

        function updateTotalUnreadBadge() {
            const chatUnread = Object.values(unreadCounts).reduce((sum, count) => sum + count, 0);
            console.log('Chat unread count:', chatUnread); // Debug log
            
            // Fetch all unread notifications count from server
            fetch('/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Server unread count:', data.count); // Debug log
                        
                        // Only use server count for non-chat notifications
                        const nonChatNotifications = data.count - data.chat_count; // Assuming server sends chat_count
                        const totalUnread = nonChatNotifications + chatUnread;
                        
                        
                        // Update badge
                        const badge = document.getElementById('totalUnreadBadge');
                        if (badge) {
                            badge.textContent = totalUnread;
                            badge.style.display = totalUnread > 0 ? 'inline-block' : 'none';
                        }
                        
                        const indicator = document.getElementById('adminNotificationIndicator');
                        if (indicator) {
                            indicator.style.display = totalUnread > 0 ? 'block' : 'none';
                        }
                    }
                })
                .catch(error => console.error('Error fetching unread count:', error));
        }

        // Update the handlePusherMessage function to handle unread counts in real-time
        function handlePusherMessage(data) {
            console.log('Handling Pusher message:', data);
            
            // Extract the message content
            const messageContent = data.message.message;
            const senderId = data.message.sender_id;
            const roomId = data.message.chat_room_id;
            
            if (senderId === {{ Auth::id() }} && pendingMessages.has(messageContent)) {
                return;
            }
            
            // Check if we've already processed this message ID
            if (senderId === {{ Auth::id() }} && message.id && processedMessageIds.has(message.id)) {
                return;
            }
            
            // It's a new message, so display it if we're in the same room
            if (roomId === currentRoomId) {
                console.log('Message is for current room, displaying it');
                appendMessage(data.message, senderId === {{ Auth::id() }});
                scrollToBottom();
                
                // Mark as read if it's not our message
                if (senderId !== {{ Auth::id() }}) {
                    console.log('Message is from someone else, marking as read');
                    markMessagesAsRead(roomId);
                }
            } else {
                // Increment unread count for this room
                const currentCount = unreadCounts[roomId] || 0;
                console.log(`Message is for another room, incrementing unread count from ${currentCount} to ${currentCount + 1}`);
                updateUnreadCount(roomId, currentCount + 1);
                
            }
        }

        // Function to setup Pusher for all rooms
        function setupGlobalPusher() {
            try {
                // Create Pusher instance if it doesn't exist
                if (!pusher) {
                    const options = {
                        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
                        forceTLS: true
                    };
                    
                    pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', options);
                }
                
                // Subscribe to all chat rooms initially
                document.querySelectorAll('.campaign-user[data-room-id]').forEach(user => {
                    const roomId = user.getAttribute('data-room-id');
                    if (roomId) {
                        console.log('Initially subscribing to room:', roomId);
                        subscribeToRoom(roomId);
                    }
                });

                // Subscribe to read status channel
                subscribeToReadStatusChannel();

            } catch (error) {
                console.error('Error setting up global Pusher:', error);
            }
        }

        function updateCreatorStatus(creatorId, isOnline) {
            const userElement = document.querySelector(`.campaign-user[data-user-id="${creatorId}"]`);
            if (userElement) {
                userElement.setAttribute('data-is-online', isOnline.toString());
                const statusIndicator = userElement.querySelector('.status-indicator');
                if (statusIndicator) {
                    statusIndicator.className = `status-indicator ${isOnline ? 'status-online' : 'status-offline'}`;
                }
            }
        }

        function subscribeToRoom(roomId) {
            const channelName = `chat.${roomId}`;
            
            // Check if we're already subscribed
            if (subscribedChannels.has(channelName)) {
                return subscribedChannels.get(channelName);
            }
            // Subscribe to new channel
            const channel = pusher.subscribe(channelName);
            
            // Store the channel reference
            subscribedChannels.set(channelName, channel);
            
            // Bind events
            channel.bind('new.message', function(data) {
                handlePusherMessage(data, roomId);
            });

            return channel;
        }

        function subscribeToReadStatusChannel() {
            const channelName = `read-status.{{ Auth::id() }}`;
            const channel = pusher.subscribe(channelName);
            
            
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
            
            appendMessage(message, message.sender_id);
            // Only handle creator messages for unread counts
            if (message.sender_type === 'creator') {
                // Update unread count if not in current room
                if (currentRoomId !== roomId) {
                    unreadCounts[roomId] = (unreadCounts[roomId] || 0) + 1;
                    updateUnreadCount(roomId, unreadCounts[roomId]);
                } else {
                    markMessagesAsReadAndUpdateNotifications(roomId);
                }
            }
        }

        function handleMessagesRead(data) {
            const roomId = data.roomId;
            console.log(`Messages marked as read in room ${roomId}`);
            
            // Update unread count for this room
            unreadCounts[roomId] = 0;
            updateUnreadCount(roomId, 0);
            
            // Update UI elements
            const userElement = document.querySelector(`.campaign-user[data-room-id="${roomId}"]`);
            if (userElement) {
                userElement.classList.remove('has-unread');
                const badge = userElement.querySelector('.badge-unread');
                if (badge) {
                    badge.style.display = 'none';
                }
            }
            
            // Update notifications list if exists
            const notificationsList = document.getElementById('adminNotificationsList');
            if (notificationsList && roomId) {
                const notifications = notificationsList.querySelectorAll(`[data-notification-id="room_id_${roomId}"]`);
                notifications.forEach(notification => notification.remove());
            }

            updateTotalUnreadBadge();
        }

        window.selectChatRoom = function(roomId, userName) {
            const userElement = document.querySelector(`.campaign-user[data-room-id="${roomId}"]`);
            if (userElement) {
                userElement.click();
            } else {
                console.log('User element not found, initializing chat directly');
                // initializeChat(roomId, userName);
                initializeChat(roomId, userName, true);

            }
        };

        function loadCreatorDetails(roomId) {
            const loadingState = document.getElementById('loading-state');
            const campaignsList = document.getElementById('campaignsList');
            
            if (!campaignsList) {
                console.error('Campaign list element not found');
                return;
            }

            if (loadingState) loadingState.style.display = 'block';
            campaignsList.style.opacity = '0.5';

            fetch(`/chat/${roomId}/creator-details`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCreatorDetails(data.details);
                    } else {
                        throw new Error(data.message || 'Failed to load creator details');
                    }
                })
                .catch(error => {
                    console.error('Error loading creator details:', error);
                    campaignsList.innerHTML = `
                        <div class="text-center p-4">
                            <div class="mb-3">
                                <i class="mdi mdi-alert-circle-outline" style="font-size: 48px; color: #ea5455;"></i>
                            </div>
                            <h5 class="mb-2">Error Loading Details</h5>
                            <p class="text-muted mb-0">Unable to load campaign details. Please try again later.</p>
                        </div>
                    `;
                })
            .finally(() => {
                if (loadingState) loadingState.style.display = 'none';
                campaignsList.style.opacity = '1';
            });
        }

        function updateCreatorDetails(details) {
            const campaignsList = document.getElementById('campaignsList');
            campaignsList.innerHTML = '';

            if (!details.campaigns || details.campaigns.length === 0) {
                campaignsList.innerHTML = `
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="mdi mdi-clipboard-text-outline" style="font-size: 48px; color: #b38bfe;"></i>
                        </div>
                        <h5 class="mb-2">No Active Campaigns</h5>
                        <p class="text-muted mb-0">This creator is not currently assigned to any campaigns or deliverables.</p>
                    </div>
                `;
                return;
            }

            details.campaigns.forEach((campaign, campaignIndex) => {
                const deliverablesHTML = campaign.deliverables.map((deliverable, deliverableIndex) => `
                    <div class="deliverable-card">
                        <div class="deliverable-header">
                            <div>
                                <h6 class="deliverable-title">${deliverable.name}</h6>
                            </div>
                            <span class="status-badge badge-${getStatusBadgeColor(deliverable.status.toLowerCase())}">${deliverable.status.replace('_', ' ')}</span>
                        </div>

                        <div class="deliverable-info">
                            <div class="info-label">Upcoming Date</div>
                            <div class="info-value">${deliverable.launch_date}</div>
                            
                            <div class="info-label">Budgets</div>
                            <div class="info-value">
                                <span class="budget-value">
                                    <i class="mdi mdi-currency-usd"></i>
                                    ${deliverable.budget}
                                </span>
                            </div>
                        </div>
                        <div class="content-guidelines">
                            ${(() => {
                                const guidelinesAccordionId = `guidelines-${campaignIndex}-${deliverableIndex}`;
                                if (deliverable.guidelines && deliverable.guidelines.length > 0) {
                                    return `
                                        <div class="custom-accordion" id="${guidelinesAccordionId}">
                                            <div class="custom-accordion-header" onclick="toggleAccordion('${guidelinesAccordionId}')">
                                                <div class="d-flex justify-content-between w-100 align-items-center">
                                                    <span>Guidelines/Requirements</span>
                                                    <i class="mdi mdi-chevron-down accordion-chevron"></i>
                                                </div>
                                            </div>
                                            <div class="custom-accordion-content">
                                                <div class="custom-accordion-body">
                                                    <ul>
                                                        ${deliverable.guidelines.map(g => `<li>${g}</li>`).join('')}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                } else {
                                    return `
                                         <div class="deliverable-info">
                                            <div class="info-label">Guidelines/Requirements</div>
                                            <div class="info-value">N/A</div>
                                        </div>
                                    `;
                                }
                            })()}
                        </div>

                        <div class="content-submissions">
                            ${deliverable.content_submissions.map((submission, submissionIndex) => {
                                const accordionId = `accordion-${campaignIndex}-${deliverableIndex}-${submissionIndex}`;

                                return `
                                    <div class="custom-accordion" id="${accordionId}">
                                        <div class="custom-accordion-header" onclick="toggleAccordion('${accordionId}')">
                                           
                                         <div class="d-flex justify-content-between w-100 align-items-center">
                                                <span>Submission</span>
                                                <span class="submission-status status-${submission.status.toLowerCase()}">${submission.status.replace('_', ' ')}</span>
                                                <i class="mdi mdi-chevron-down accordion-chevron"></i>
                                        </div>

                                        </div>
                                        <div class="custom-accordion-content">
                                            <div class="custom-accordion-body">

                                            <div class="highlight-latest-submission">
                                                <div class="submission-details">

                                                    <div class="submission-label">Status</div>
                                                    <div class="submission-value">${submission.status.replace('_', ' ')}</div>

                                                    <div class="submission-label">Caption</div>
                                                    <div class="submission-value">${submission.caption}</div>
                                                    
                                                    <div class="submission-label">Created At</div>
                                                        <div class="submission-value">${new Date(submission.created_at).toLocaleDateString()}</div>

                                                    
                                                    ${submission.feedback ? `
                                                        <div class="submission-label">Feedback</div>
                                                        <div class="submission-value">${submission.feedback}</div>
                                                    ` : ''}
                                                </div>
                                                
                                                <div class="submission-image mb-4">
                                                    <img src="storage/${submission.file_path}" alt="Submission Image">
                                                </div>
                                             </div>

                                                ${submission.content_submission_histories && submission.content_submission_histories.length > 0 ? `
                                                    <div class="submission-history mt-4">
                                                        <h6 class="mb-3">Submission History</h6>
                                                        ${submission.content_submission_histories.map(history => `
                                                            <div class="history-item mb-3">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <span class="status-badge status-${history.status.toLowerCase()}">${history.status.replace('_', ' ')}</span>
                                                                    <small class="text-muted">${new Date(history.created_at).toLocaleDateString()}</small>
                                                                </div>
                                                                <div class="submission-details">
                                                                   ${history.updated_by_type === 'creator' ? `
                                                                    <div class="submission-label">Caption</div>
                                                                    <div class="submission-value">${history.caption}</div>
                                                                    ` : ''}

                                                                    <div class="submission-label">Updated By</div>
                                                                    <div class="submission-value">${history.updated_by_type}</div>


                                                                    ${history.feedback ? `
                                                                        <div class="submission-label">Feedback</div>
                                                                        <div class="submission-value">${history.feedback}</div>
                                                                    ` : ''}
                                                                </div>

                                                                ${!history.feedback ? `
                                                                    <div class="submission-image mt-3">
                                                                        <img src="storage/${history.file_path}" alt="History Image">
                                                                    </div>
                                                                ` : ''}
                                                            </div>
                                                        `).join('')}
                                                    </div>
                                                ` : ''}
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    </div>
                `).join('');

            
                const campaignSection = document.createElement('div');
                campaignSection.classList.add('campaign-section', 'mb-4');
                campaignSection.innerHTML = `
                    <h5 class="mb-3">${campaign.name}</h5>
                    ${deliverablesHTML}
                `;
                campaignsList.appendChild(campaignSection);
            });

            // Add the toggle function

            const script = document.createElement('script');
            script.textContent = `
                function toggleAccordion(accordionId) {
                    const clickedAccordion = document.getElementById(accordionId);
                    const isOpen = clickedAccordion.classList.contains('active');

                    document.querySelectorAll('.custom-accordion').forEach(accordion => {
                        accordion.classList.remove('active');
                        const icon = accordion.querySelector('.accordion-chevron');
                        if (icon) {
                            icon.classList.remove('mdi-chevron-up');
                            icon.classList.add('mdi-chevron-down');
                        }
                    });

                    if (!isOpen) {
                        clickedAccordion.classList.add('active');
                        const icon = clickedAccordion.querySelector('.accordion-chevron');
                        if (icon) {
                            icon.classList.remove('mdi-chevron-down');
                            icon.classList.add('mdi-chevron-up');
                        }
                    }
                }
            `;
            document.body.appendChild(script);

        }

        function getStatusBadgeColor(status) {
            const colors = {
                'pending': 'warning',
                'in_progress': 'info',
                'completed': 'success',
                'late': 'danger',
                'cancelled': 'secondary'
            };
            return colors[status] || 'primary';
        }
        
        const urlParams = new URLSearchParams(window.location.search);
        const roomParam = urlParams.get('room');
        const nameParam = urlParams.get('name');
        
        if (roomParam && nameParam) {
            const userElement = document.querySelector(`.campaign-user[data-room-id="${roomParam}"]`);
            if (userElement) {
                setTimeout(() => userElement.click(), 500);
            } else {
                setTimeout(() => initializeChat(roomParam, nameParam, true), 500);

            }
            
            window.history.replaceState({}, document.title, '/chat');
        }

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

        const messageForm = document.getElementById('messageForm');
        const originalObserver = messageForm.onsubmit;
        
        messageForm.onsubmit = function(e) {
            if (originalObserver) {
                originalObserver.call(this, e);
            }
            
            setTimeout(() => {
                messageInput.style.height = 'auto';
            }, 0);
        };

        window.addEventListener('beforeunload', () => {
            subscribedChannels.forEach((channel, channelName) => {
                pusher.unsubscribe(channelName);
            });
            subscribedChannels.clear();
        });

        // Add this CSS first
        function updateEmptyState() {
            const chatMessages = document.getElementById('chatMessages');
            
            if (!currentRoomId) {
                // Hide campaign sidebar
                toggleCampaignSidebar(false);
                
                // Update chat area empty state
                chatMessages.innerHTML = `
                    <div class="empty-chat-state">
                        <i class="mdi mdi-message-outline mb-2" style="font-size: 48px; color: #b38bfe;"></i>
                        <h5 class="mb-2">Welcome to Chat Room</h5>
                        <p class="text-muted">Select a creator from the list to start messaging</p>
                    </div>
                `;
            }
        }

        updateEmptyState();

        function toggleCampaignSidebar(show = null) {
            const sidebar = document.getElementById('campaignSidebar');
            const mainArea = document.getElementById('chatMainArea');
            
            if (show === null) {
                show = sidebar.classList.contains('d-none');
            }

            if (show) {
                mainArea.classList.remove('col-md-9');
                mainArea.classList.add('col-md-6');
                setTimeout(() => {
                    sidebar.classList.remove('d-none');
                }, 300);

            } else {
                mainArea.classList.remove('col-md-6');
                mainArea.classList.add('col-md-9');
                sidebar.classList.add('d-none');
               
            }
        }
    });
</script>

@endsection



