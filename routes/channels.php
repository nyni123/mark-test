<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CampaignsUsers;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('private-chat.{roomId}', function ($user, $roomId) {
    $room = ChatRoom::find($roomId);
    return $room && ($user->id === $room->creator_id || $user->id === $room->admin_id);
});

Broadcast::channel('presence-chat.{roomId}', function ($user, $roomId) {
    $room = ChatRoom::find($roomId);
    if ($room && ($user->id === $room->creator_id || $user->id === $room->admin_id)) {
        return [
            'id' => $user->id,
            'name' => $user->name
        ];
    }
});

Broadcast::channel('chat.{roomId}', function ($user, $roomId) {
    // Add debug log
    \Log::info('Channel authorization check', [
        'user_id' => $user->id,
        'room_id' => $roomId
    ]);

    if (Auth::guard('web')->check()) {
        return \App\Models\ChatRoom::where('id', $roomId)
            ->where('admin_id', $user->id)
            ->exists();
    }
    
    if (Auth::guard('campaigns_users')->check()) {
        return \App\Models\ChatRoom::where('id', $roomId)
            ->where('creator_id', $user->id)
            ->exists();
    }

    return false;
});

// Notification channels for admin users
Broadcast::channel('notifications.admin.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Notification channels for creator users
Broadcast::channel('notifications.creator.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('status', function ($user) {
    return [
        'id' => $user->id,
        'name' => $user->name,
        'type' => Auth::guard('campaigns_users')->check() ? 'creator' : 'admin'
    ];
});