<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use App\Models\CampaignsUsers;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get notifications for the authenticated user
     */
    public function index(Request $request)
    {
        $userType = $this->getUserType();
        $userId = $this->getUserId();
        
        $notifications = Notification::where('recipient_id', $userId)
        ->where('recipient_type', $userType)
        ->where('is_read', false)
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        if($userType == 'admin'){
            // Get chat messages only for creators created by this admin
            $chatMessages = ChatMessage::whereHas('room.creator', function($query) use ($userId) {
                    $query->where('created_by', $userId);
                })
                ->where('sender_type', 'creator')
                ->where('is_read', false)
                ->get();

            $notifications = $notifications->merge($chatMessages);
        }
            
        if($userType == 'creator') {
            $chatRoom = ChatRoom::where('creator_id', $userId)->first();

            if($chatRoom) {
                $chatMessages = ChatMessage::where('chat_room_id', $chatRoom->id)
                    ->where('sender_type', 'admin')
                    ->where('is_read', false)
                    ->get();


                $notifications = $notifications->merge($chatMessages);
            }
        }
        // Manually load the sender relationship based on sender_type
        $notifications->each(function ($notification) {
            if ($notification->sender_type === 'admin') {
                $notification->load('adminSender');
            } elseif ($notification->sender_type === 'creator') {
                $notification->load('creatorSender');
            }
        });
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'notifications' => $notifications
            ]);
        }
        return view('notifications.index', compact('notifications'));
    }
    
    /**
     * Get unread notification count for the current user
     */
    public function getUnreadCount_old()
    {
        $userType = $this->getUserType();
        $userId = $this->getUserId();
        
        if (!$userType || !$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        
        $count = Notification::where('recipient_id', $userId)
            ->where('recipient_type', $userType)
            ->where('is_read', false)
            ->count();
            
        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }
    
    /**
     * Mark a notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $notificationType = $request->input('notificationType', '');

        // If it's a chat message (type is 'message' or empty)
        if ($notificationType === 'message' || empty($notificationType)) {
            $chatMessage = ChatMessage::where('id', $id)
                ->where('is_read', false)
                ->first();

            if ($chatMessage) {
                $chatMessage->is_read = true;
                $chatMessage->save();
                return response()->json(['success' => true]);
            }
        }

        // For other notification types
        $userType = $this->getUserType();
        $userId = $this->getUserId();
        
        $notification = Notification::where('id', $id)
            ->where('recipient_id', $userId)
            ->where('recipient_type', $userType)
            ->first();
        
        if ($notification) {
            $notification->is_read = true;
            $notification->save();
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $userType = $this->getUserType();
        $userId = $this->getUserId();
        
        if($userType == 'admin') {
            $chatMessages = ChatMessage::where('sender_type', 'creator')
                ->where('is_read', false)
                ->get();

            foreach ($chatMessages as $message) {
                $message->is_read = true;
                $message->save();
            }

            $notifications = Notification::where('recipient_id', $userId)
                ->where('recipient_type', $userType)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return response()->json(['success' => true]);
        }

        if($userType == 'creator') {
            $chatMessages = ChatMessage::where('sender_type', 'admin')
                ->where('is_read', false)
                ->get();

            foreach ($chatMessages as $message) {
                $message->is_read = true;
                $message->save();
            }
            
            $notifications = Notification::where('recipient_id', $userId)
                ->where('recipient_type', $userType)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return response()->json(['success' => true]);
        }
        
        Notification::where('recipient_id', $userId)
            ->where('recipient_type', $userType)
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
    
    /**
     * Send a notification
     */
    public function sendNotification(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|integer',
            'recipient_type' => 'required|in:admin,creator',
            'type' => 'required|string',
            'title' => 'required|string',
            'message' => 'required|string',
            'link' => 'nullable|string',
            'data' => 'nullable|array'
        ]);
        
        $userType = $this->getUserType();
        $userId = $this->getUserId();
        
        // Verify recipient exists
        if ($request->recipient_type === 'admin') {
            $recipient = User::findOrFail($request->recipient_id);
        } else {
            $recipient = CampaignsUsers::findOrFail($request->recipient_id);
        }
        
        $notification = Notification::create([
            'recipient_id' => $request->recipient_id,
            'recipient_type' => $request->recipient_type,
            'sender_id' => $userId,
            'sender_type' => $userType,
            'type' => $request->type,
            'title' => $request->title,
            'message' => $request->message,
            'link' => $request->link,
            'data' => $request->data,
            'is_read' => false
        ]);
        
        // Broadcast the notification
        event(new \App\Events\NewNotification($notification));
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Helper method to determine user type
     */
    private function getUserType()
    {
        if (Auth::guard('web')->check()) {
            return 'admin';
        } elseif (Auth::guard('campaigns_users')->check()) {
            return 'creator';
        }
        
        abort(403, 'Unauthorized');
    }
    
    /**
     * Helper method to get user ID
     */
    private function getUserId()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        } elseif (Auth::guard('campaigns_users')->check()) {
            return Auth::guard('campaigns_users')->id();
        }
        
        abort(403, 'Unauthorized');
    }
    
    /**
     * Get unread notifications for the current user
     */
    public function getUnreadNotifications()
    {
        try {
            $userType = $this->getUserType();
            $userId = $this->getUserId();

            // Get regular notifications
            $notifications = Notification::where('recipient_id', $userId)
                ->where('recipient_type', $userType)
                ->where('is_read', false)
                ->with(['adminSender'])
                ->orderBy('created_at', 'desc')
                ->limit(5)  // Get up to 5 regular notifications
                ->get();

            // Get unread chat messages
            $chatMessages = [];
            if ($userType === 'admin') {
                $chatRoom = ChatRoom::where('admin_id', $userId)->first();

                $chatMessages = ChatMessage::where('sender_type', 'creator')
                    ->where('is_read', false)
                    ->where('chat_room_id', $chatRoom->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)  // Get up to 5 chat messages
                    ->with('sender')
                    ->get()
                    ->map(function ($message) {
                        return [
                            'id' => "chat_{$message->id}",
                            'type' => 'message',
                            'title' => $message->sender ? $message->sender->name : 'Creator',
                            'message' => $message->message,
                            'created_at' => $message->created_at,
                            'link' => '/chat?room=' . $message->chat_room_id . '&name=' . urlencode($message->sender->name ?? 'Unknown'),
                            'is_chat' => true,
                            'sender_name' => $message->sender ? $message->sender->name : 'Creator',
                            'room_id' => $message->chat_room_id
                        ];
                    });
            } elseif ($userType === 'creator') {
                $chatRoom = ChatRoom::where('creator_id', $userId)->first();
                
                if ($chatRoom) {
                    $chatMessages = ChatMessage::where('chat_room_id', $chatRoom->id)
                        ->where('sender_type', 'admin')
                        ->where('is_read', false)
                        ->orderBy('created_at', 'desc')
                        ->limit(5)  // Get up to 5 chat messages
                        ->with('adminSender')
                        ->get()
                        ->map(function ($message) {
                            return [
                                'id' => "chat_{$message->id}",
                                'type' => 'message',
                                'title' => $message->adminSender ? $message->adminSender->name : 'Admin',
                                'message' => $message->message,
                                'created_at' => $message->created_at,
                                'link' => '/creator/chat',
                                'is_chat' => true,
                                'sender_name' => $message->adminSender ? $message->adminSender->name : 'Admin',
                                'room_id' => $message->chat_room_id
                            ];
                        });
                }
            }

            // Merge and sort all notifications
            $allNotifications = collect($notifications)
                ->concat($chatMessages)
                ->sortByDesc('created_at')
                ->take(5)  // Take the 5 most recent items after merging
                ->values();

            // Add sender information for regular notifications
            foreach ($allNotifications as $notification) {
                if (!isset($notification['is_chat'])) {
                    $notification->sender_name = $notification->sender_type === 'admin' && $notification->adminSender 
                        ? $notification->adminSender->name 
                        : ($notification->sender_type === 'system' ? 'System' : 'Unknown');
                }
            }

            return response()->json([
                'success' => true,
                'notifications' => $allNotifications
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getUnreadCount()
    {
        try {
            $userType = $this->getUserType();
            $userId = $this->getUserId();

            // Get regular notifications count
            $notificationCount = Notification::where('recipient_id', $userId)
                ->where('recipient_type', $userType)
                ->where('is_read', false)
                ->count();

            // Get unread chat messages count
            $chatCount = 0;
            if ($userType === 'admin') {
                $chatRoom = ChatRoom::where('admin_id', $userId)->first();

                $chatCount = ChatMessage::where('sender_type', 'creator')
                    ->where('is_read', false)
                    ->where('chat_room_id', $chatRoom->id)
                    ->count();
            } elseif ($userType === 'creator') {
                $chatRoom = ChatRoom::where('creator_id', $userId)->first();
                if ($chatRoom) {
                    $chatCount = ChatMessage::where('chat_room_id', $chatRoom->id)
                        ->where('sender_type', 'admin')
                        ->where('is_read', false)
                        ->count();
                }
            }

            return response()->json([
                'success' => true,
                'count' => $notificationCount + $chatCount,
                'notification_count' => $notificationCount,
                'chat_count' => $chatCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching notification count'
            ], 500);
        }
    }
}