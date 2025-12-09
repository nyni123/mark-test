<?php

namespace App\Http\Controllers\chat;

use App\Events\NewChatMessage;
use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Models\Campaigns;
use App\Models\CampaignsUsers;
use App\Models\Deliverable;
use App\Models\DeliverableCreator;
use App\Models\ContentSubmission;
use App\Models\DeliverableGuideline;
use App\Models\DeliverableGuidelineCreator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\PusherController;

class ChatController extends Controller
{
    private function isAdmin()
    {
        return Auth::guard('web')->check();
    }

    // Update the index method to properly identify users with chat rooms
    public function index()
    {
        // Check if user is admin or creator
        $isAdmin = Auth::guard('web')->check();
        $isCreator = Auth::guard('campaigns_users')->check();

        if (!$isAdmin && !$isCreator) {
            return redirect()->route('login');
        }

        try {
            if ($isAdmin) {
                // Get all campaign users
                $campaignUsers = DB::table('campaigns_users')
                    ->join('campaigns', 'campaigns_users.campaign_id', '=', 'campaigns.id')
                    ->select(
                        'campaigns_users.id',
                        'campaigns_users.name',
                        'campaigns_users.email',
                        'campaigns_users.profile_image',
                        'campaigns.campaign_name',
                        'campaigns_users.status',
                        'campaigns_users.last_seen_at',
                        'campaigns_users.is_online'
                    )
                    ->where('campaigns_users.created_by', auth()->user()->id)
                    ->get();

                // Get all chat rooms for the admin
                $chatRooms = ChatRoom::where('admin_id', Auth::id())
                    ->with(['creator', 'lastMessage'])
                    ->get();

                // Create a lookup array of room IDs by creator ID
                $roomsByCreator = [];
                foreach ($chatRooms as $room) {
                    $roomsByCreator[$room->creator_id] = $room->id;
                }

                // Prepare users with chat info
                $allUsers = [];
                foreach ($campaignUsers as $user) {
                    $hasChat = isset($roomsByCreator[$user->id]);
                    $roomId = $hasChat ? $roomsByCreator[$user->id] : null;

                    // Get unread count and last message time if there's a chat room
                    $unreadCount = 0;
                    $lastMessageTime = null;
                    if ($roomId) {
                        $unreadCount = ChatMessage::where('chat_room_id', $roomId)
                            ->where('sender_type', 'creator')
                            ->where('is_read', false)
                            ->count();
                        
                        $lastMessage = ChatMessage::where('chat_room_id', $roomId)
                            ->orderBy('created_at', 'desc')
                            ->first();
                        
                        $lastMessageTime = $lastMessage ? $lastMessage->created_at : null;
                    }
                    
                    // Add chat room info to user object
                    $user->has_chat = $hasChat;
                    $user->room_id = $roomId;
                    $user->unread_count = $unreadCount;
                    $user->last_message_time = $lastMessageTime;
                    $user->is_online = (bool)$user->is_online;
                    
                    $allUsers[] = $user;
                }
                
                // Sort users by last message time (most recent first)
                usort($allUsers, function($a, $b) {
                    // Users with chats come first
                    if ($a->has_chat && !$b->has_chat) return -1;
                    if (!$a->has_chat && $b->has_chat) return 1;
                    
                    // Then sort by last message time
                    if ($a->last_message_time && $b->last_message_time) {
                        return $b->last_message_time <=> $a->last_message_time;
                    }
                    
                    // If one has a message and the other doesn't
                    if ($a->last_message_time && !$b->last_message_time) return -1;
                    if (!$a->last_message_time && $b->last_message_time) return 1;
                    
                    // If neither has messages, sort by name
                    return $a->name <=> $b->name;
                });

                return view('content.chat.admin-index', [
                    'chatRooms' => $chatRooms,
                    'campaignUsers' => ['All Users' => $allUsers]
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Error in chat index: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while loading the chat.');
        }
    }


    public function creatorChat()
    {
        $creator = Auth::guard('campaigns_users')->user();

        try {
            // Creator view - show only their chat with admin
            $chatRoom = ChatRoom::where('creator_id', $creator->id)
                ->first();

            // Create chat room with admin if it doesn't exist
            if (!$chatRoom) {
                $createdBy = CampaignsUsers::where('id', $creator->id)->first();
                $admin = User::where('id', $createdBy->created_by)->first();
                if ($admin) {
                    $chatRoom = ChatRoom::create([
                        'admin_id' => $admin->id,
                        'creator_id' => $creator->id,
                        'name' => 'Chat with Admin',
                        'is_active' => true
                    ]);
                }
            }

            return view('content.chat.creator-chat', compact('chatRoom'));
        } catch (\Exception $e) {
            \Log::error('Error in creator chat: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while loading the chat.');
        }
    }

    public function getAdminChat()
    {
        try {
            $admin = User::whereRaw("email LIKE '%@creatorspilot.com'")->first();
            if (!$admin) {
                throw new \Exception('No admin found');
            }

            // Find or create chat room with admin
            $room = ChatRoom::firstOrCreate(
                [
                    'creator_id' => Auth::id(),
                    'admin_id' => $admin->id,
                ],
                [
                    'name' => 'Chat with Admin',
                    'is_active' => true
                ]
            );

            return response()->json([
                'success' => true,
                'room' => $room
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createRoom(Request $request)
    {
        try {
            if (!$this->isAdmin()) {
                throw new \Exception('Unauthorized action');
            }

            $request->validate([
                'id' => 'required|exists:campaigns_users,id'
            ]);

            // Find the existing campaign user
            $campaignUser = CampaignsUsers::findOrFail($request->id);

            // Check if room already exists
            $existingRoom = ChatRoom::where('admin_id', Auth::id())
                                    ->where('creator_id', $campaignUser->id)
                                    ->first();

            if ($existingRoom) {
                return response()->json([
                    'success' => true,
                    'room' => $existingRoom
                ]);
            }

            // Create new room
            $room = ChatRoom::create([
                'admin_id' => Auth::id(),
                'creator_id' => $campaignUser->id,
                'name' => 'Chat with ' . $campaignUser->name,
                'is_active' => true
            ]);

            return response()->json([
                'success' => true,
                'room' => $room
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getMessages($roomId)
    {
        try {
            $messages = ChatMessage::where('chat_room_id', $roomId)
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($message) {
                    $senderData = null;
                    
                    if ($message->sender_type === 'admin') {
                        $senderData = User::select('id', 'name', 'email')
                            ->where('id', $message->sender_id)
                            ->first();
                    } else {
                        $senderData = CampaignsUsers::select('id', 'name', 'email')
                            ->where('id', $message->sender_id)
                            ->first();
                    }

                    $messageArray = $message->toArray();
                    $messageArray['sender'] = $senderData;
                    
                    return $messageArray;
                });

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting messages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function sendMessage(Request $request, $roomId)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            // Create message
            $message = new ChatMessage([
                'chat_room_id' => $roomId,
                'sender_id' => Auth::id(),
                'sender_type' => 'admin',
                'message' => $request->message,
                'is_read' => false
            ]);
            $message->save();

            // Manually load the sender with necessary data
            $sender = User::select('id', 'name', 'email')
                ->where('id', Auth::id())
                ->first();
            
            // Create a formatted message array for broadcasting
            $formattedMessage = $this->formatMessageForBroadcast($message, $sender);

            // Uncomment this line to enable broadcasting
            broadcast(new NewChatMessage((object)$formattedMessage))->toOthers();

            return response()->json([
                'success' => true,
                'message' => $formattedMessage
            ]);
        } catch (\Exception $e) {
            \Log::error('Error sending message: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function markMessagesAsRead1($roomId)
    {
        try {
            // Verify the room exists and the user has access
            $chatRoom = ChatRoom::where('id', $roomId)
                ->where('admin_id', Auth::id())
                ->firstOrFail();
            
            // Mark all messages from the creator as read
            $updated = ChatMessage::where('chat_room_id', $roomId)
                ->where('sender_type', 'creator')
                ->where('is_read', false)
                ->update(['is_read' => true]);
            
            return response()->json([
                'success' => true,
                'message' => 'Messages marked as read',
                'count' => $updated
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking messages as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Unable to mark messages as read'
            ], 500);
        }
    }

    public function markMessagesAsRead($roomId)
    {
        try {
            // Check if user is admin or creator
            $isAdmin = Auth::guard('web')->check();
            $isCreator = Auth::guard('campaigns_users')->check();
            
            if (!$isAdmin && !$isCreator) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized'
                ], 401);
            }
            
            // Verify the room exists and the user has access
            $query = ChatRoom::where('id', $roomId);
            
            if ($isAdmin) {
                $query->where('admin_id', Auth::id());
                $senderType = 'creator'; // Admin is marking messages from creators as read
                $chatRoom = $query->first();
                $adminId = $chatRoom ? $chatRoom->admin_id : null;
            } else {
                $query->where('creator_id', Auth::guard('campaigns_users')->id());
                $senderType = 'admin'; // Creator is marking messages from admin as read
                $chatRoom = $query->first();
                $creatorId = $chatRoom ? $chatRoom->creator_id : null;
            }
            
            $chatRoom = $query->firstOrFail();
            
            // Mark messages as read based on sender type
            $updated = ChatMessage::where('chat_room_id', $roomId)
                ->where('sender_type', $senderType)
                ->where('is_read', false)
                ->update(['is_read' => true]);
            
            // Broadcast the messages read event
            if ($updated > 0) {
                if ($isAdmin) {
                    // When admin reads creator messages, broadcast to admin's channel
                    broadcast(new \App\Events\NewChatMessage(null, 'read_status', $roomId, $adminId));
                } else {
                    // Also broadcast to creator's channel
                    broadcast(new \App\Events\NewChatMessage(null, 'read_status', $roomId, $creatorId));
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Messages marked as read',
                'count' => $updated
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking messages as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Unable to mark messages as read'
            ], 500);
        }
    }
    public function adminIndex()
    {
        try {
            // Get all creators from campaigns_users
            $creators = CampaignsUsers::select([
                'campaigns_users.id',
                'campaigns_users.name',
                'campaigns_users.email',
                'campaigns_users.profile_image',
                'campaigns.name as campaign_name',
                'chat_rooms.id as room_id',
                DB::raw('COUNT(DISTINCT CASE WHEN chat_messages.is_read = 0 AND chat_messages.sender_id = campaigns_users.id THEN chat_messages.id END) as unread_count'),
                DB::raw('MAX(chat_messages.created_at) as last_message_time')
            ])
            ->join('campaigns', 'campaigns.id', '=', 'campaigns_users.campaign_id')
            ->leftJoin('chat_rooms', function($join) {
                $join->on('chat_rooms.creator_id', '=', 'campaigns_users.id')
                    ->where('chat_rooms.admin_id', '=', Auth::id());
            })
            ->leftJoin('chat_messages', 'chat_messages.chat_room_id', '=', 'chat_rooms.id')
            ->where('campaigns_users.role', 'creator')
            ->groupBy(
                'campaigns_users.id',
                'campaigns_users.name',
                'campaigns_users.email',
                'campaigns_users.profile_image',
                'campaigns.name',
                'chat_rooms.id'
            )
            ->get();

            // Group by campaigns
            $campaignUsers = [];
            foreach ($creators as $creator) {
                $campaignName = $creator->campaign_name ?? 'Other';
                $campaignUsers[$campaignName][] = (object) [
                    'id' => $creator->id,
                    'name' => $creator->name,
                    'email' => $creator->email,
                    'profile_image' => $creator->profile_image,
                    'room_id' => $creator->room_id,
                    'unread_count' => (int) ($creator->unread_count ?? 0),
                    'last_message_time' => $creator->last_message_time,
                    'has_chat' => !is_null($creator->room_id)
                ];
            }

            // Sort each campaign's users (chat users first, then by last message time)
            foreach ($campaignUsers as &$users) {
                usort($users, function($a, $b) {
                    if ($a->has_chat && !$b->has_chat) return -1;
                    if (!$a->has_chat && $b->has_chat) return 1;
                    if ($a->last_message_time && $b->last_message_time) {
                        return strtotime($b->last_message_time) - strtotime($a->last_message_time);
                    }
                    return 0;
                });
            }

            return view('content.chat.admin-index', compact('campaignUsers'));

        } catch (\Exception $e) {
            \Log::error('Error in adminIndex: ' . $e->getMessage());
            return view('content.chat.admin-index', ['campaignUsers' => []]);
        }
    }

    public function getCreatorMessages($roomId)
    {
        try {
            // Verify the creator has access to this room
            $chatRoom = ChatRoom::where('id', $roomId)
                ->where('creator_id', Auth::guard('campaigns_users')->id())
                ->firstOrFail();

            $messages = ChatMessage::where('chat_room_id', $roomId)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting creator messages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Unable to fetch messages'
            ], 500);
        }
    }

    public function sendCreatorMessage(Request $request, $roomId)
    {
        try {
            \Log::info('Starting sendCreatorMessage', [
                'room_id' => $roomId,
                'request' => $request->all()
            ]);

            $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $creatorId = Auth::guard('campaigns_users')->id();
            if (!$creatorId) {
                throw new \Exception('Creator not authenticated');
            }

            // Verify the creator exists
            $creator = CampaignsUsers::find($creatorId);
            if (!$creator) {
                throw new \Exception('Creator not found');
            }

            // Create message
            $message = new ChatMessage([
                'chat_room_id' => $roomId,
                'sender_id' => $creatorId,
                'sender_type' => 'creator',
                'message' => $request->message,
                'is_read' => false
            ]);
            $message->save();

            \Log::info('Message saved successfully', ['message_id' => $message->id]);

            // Use the formatMessageForBroadcast method
            $formattedMessage = $this->formatMessageForBroadcast($message, $creator);

            \Log::info('Message formatted for broadcast', ['formatted_message' => $formattedMessage]);

            // Uncomment this line to enable broadcasting
            broadcast(new NewChatMessage((object)$formattedMessage))->toOthers();

            return response()->json([
                'success' => true,
                'message' => $formattedMessage
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in sendCreatorMessage', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function formatMessageForBroadcast($message, $sender)
    {
        \Log::info('Formatting message for broadcast', [
            'message_id' => $message->id,
            'sender_id' => $sender->id
        ]);

        return [
            'id' => $message->id,
            'message' => $message->message,
            'chat_room_id' => $message->chat_room_id,
            'sender_id' => $message->sender_id,
            'sender_type' => $message->sender_type,
            'created_at' => $message->created_at,
            'sender' => [
                'id' => $sender->id,
                'name' => $sender->name,
                'email' => $sender->email
            ]
        ];
    }

    public function testBroadcast($roomId)
    {
        try {
            $testMessage = [
                'id' => 999,
                'message' => 'Test broadcast message at ' . now()->format('H:i:s'),
                'chat_room_id' => $roomId,
                'sender_id' => Auth::id() ?? 0,
                'sender_type' => 'system',
                'created_at' => now(),
                'sender' => [
                    'id' => Auth::id() ?? 0,
                    'name' => 'System Test',
                    'email' => 'system@test.com'
                ]
            ];

            \Log::info('Testing broadcast', [
                'test_message' => $testMessage,
                'channel' => 'chat.' . $roomId,
                'event' => 'new.message'
            ]);

            // Try both ways of broadcasting
            event(new \App\Events\NewChatMessage((object)$testMessage));
            
            return response()->json([
                'success' => true,
                'message' => 'Test broadcast sent',
                'details' => [
                    'channel' => 'chat.' . $roomId,
                    'event' => 'new.message',
                    'data' => $testMessage
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Test broadcast failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //add for notification
    public function getChatRoomsWithUnreadCount()
    {
        try {
            $rooms = ChatRoom::where('admin_id', Auth::id())
                ->with(['creator'])
                ->get();

            $messages = ChatMessage::where('sender_type', 'creator')
                ->where('is_read', false)
                ->get();

            // Add unread count to each room
            foreach ($rooms as $room) {
                $room->unread_count = ChatMessage::where('chat_room_id', $room->id)
                    ->where('sender_type', 'creator')
                    ->where('is_read', false)
                    ->count();
            }
            foreach ($messages as $message) {
                $sender_name = CampaignsUsers::where('id', $message->sender_id)->first()->name;
                $message->sender_name = $sender_name;
            }
            
            // Return both rooms and messages in the response
            return response()->json([
                'rooms' => $rooms,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting chat rooms: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch chat rooms'], 500);
        }
    }

    /**
     * Get the chat room for the authenticated creator
     */
    public function getCreatorChatRoom()
    {
        try {
            $room = ChatRoom::select('id', 'admin_id', 'creator_id', 'name', 'is_active', 'created_at', 'updated_at')
                ->where('creator_id', Auth::guard('campaigns_users')->id())
                ->first();
                
            if ($room) {
                $room->unread_count = ChatMessage::where('chat_room_id', $room->id)
                    ->where('sender_type', 'admin')
                    ->where('is_read', false)
                    ->count();

                $sender_name = User::where('id', $room->admin_id)->first()->name;
                $room->sender_name = $sender_name;

                $messages = ChatMessage::select('id', 'chat_room_id', 'sender_id', 'sender_type', 'message', 'is_read', 'created_at')
                    ->where('chat_room_id', $room->id)
                    ->where('is_read', false)
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function($message) {
                        return [
                            'id' => $message->id,
                            'chat_room_id' => $message->chat_room_id,
                            'sender_id' => $message->sender_id,
                            'sender_type' => $message->sender_type,
                            'message' => $message->message,
                            'is_read' => $message->is_read,
                            'created_at' => $message->created_at
                        ];
                    });
                
                $room->messages = $messages;
            }

            return response()->json(['room' => $room]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to fetch chat room'], 500);
        }
    }

    public function getCreatorDetails($roomId)
    {
        $chatRoom = ChatRoom::where('id', $roomId)
            ->where('admin_id', Auth::id())
            ->select('creator_id')
            ->firstOrFail();

        $creatorId = $chatRoom->creator_id;
        $creator = CampaignsUsers::findOrFail($creatorId);

        $deliverableIds = DeliverableCreator::where('user_id', $creatorId)
            ->pluck('deliverable_id');

        $contentSubmissions = ContentSubmission::with(['contentSubmissionHistories' => fn($q) => $q->latest()])
            ->where('creator_id', $creatorId)
            ->whereIn('deliverable_id', $deliverableIds)
            ->latest('updated_at')
            ->get()
            ->unique('deliverable_id');

        $deliverables = Deliverable::with(['campaign', 'deliverableBudgets'])
            ->whereIn('id', $deliverableIds)
            ->orderBy('launch_date')
            ->get();

        $assignedGuidelineIds = DeliverableGuidelineCreator::where('campaign_user_id', $creatorId)
            ->pluck('guideline_id');

        $allAssignedGuidelineIds = DeliverableGuidelineCreator::pluck('guideline_id');

        $allGuidelines = DeliverableGuideline::whereIn('id', $assignedGuidelineIds)
            ->orWhereNotIn('id', $allAssignedGuidelineIds)
            ->get()
            ->groupBy('deliverable_id');

        $campaigns = $deliverables->groupBy('campaign.campaign_name')->map(function ($group, $campaignName) use ($contentSubmissions, $allGuidelines) {
            return [
                'name' => $campaignName,
                'deliverables' => $group->map(function ($deliverable) use ($contentSubmissions, $allGuidelines) {
                    $totalBudget = $deliverable->deliverableBudgets->sum('price');
                    $submissions = $contentSubmissions->where('deliverable_id', $deliverable->id)->values();
                    $guidelines = $allGuidelines->get($deliverable->id)?->pluck('details') ?? collect();

                    return [
                        'name' => $deliverable->name,
                        'status' => $deliverable->status,
                        'launch_date' => $deliverable->launch_date->format('M d, Y'),
                        'guidelines' => $guidelines,
                        'budget' => number_format($totalBudget, 2),
                        'content_submissions' => $submissions,
                    ];
                })->values()
            ];
        })->values();

        $totalBudget = $deliverables->sum(fn($d) => optional($d->deliverableBudgets->where('creator_id', $d->creator_id)->first())->price ?? 0);

        return response()->json([
            'success' => true,
            'details' => [
                'campaigns' => $campaigns,
                'active_deliverables_count' => $deliverables->whereIn('status', [
                    Deliverable::STATUS_PENDING,
                    Deliverable::STATUS_IN_PROGRESS
                ])->count(),
                'completed_deliverables_count' => $deliverables->where('status', Deliverable::STATUS_COMPLETED)->count(),
                'total_budget' => $totalBudget,
            ]
        ]);
    }

}