<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use App\Models\CampaignsUsers;
use Illuminate\Broadcasting\PresenceChannel;
class UserPresenceChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $status;
    public $lastSeen;
    public $userName;

    public function __construct($userId, $status)
    {
        $this->userId = $userId;
        $this->status = $status;
        
        // Update the database and get user info
        $creator = CampaignsUsers::find($userId);
        if ($creator) {
            $this->userName = $creator->name;
            $this->lastSeen = now();
            $creator->updateOnlineStatus($status);
            
        }
    }

    public function broadcastOn()
    {
        return new PresenceChannel('presence-status');
        
    }

    public function broadcastAs()
    {
        return 'user.presence';
    }

    public function broadcastWith()
    {
        return [
            'user_id' => $this->userId,
            'status' => $this->status,
            'last_seen' => $this->lastSeen,
            'user_name' => $this->userName
        ];
    }
}
