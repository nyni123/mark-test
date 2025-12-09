<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = ['chat_room_id', 'sender_id', 'sender_type', 'message', 'is_read'];

    public function room()
    {
        return $this->belongsTo(ChatRoom::class, 'chat_room_id');
    }

    public function sender()
    {
        // return $this->belongsTo(CampaignsUsers::class, 'sender_id');

        if ($this->sender_type === 'admin') {
            return $this->belongsTo(User::class, 'sender_id');
        }
        
        return $this->belongsTo(CampaignsUsers::class, 'sender_id');
  
    } 

    public function creatorSender()
    {
        return $this->belongsTo(CampaignsUsers::class, 'sender_id');
    }

    public function adminSender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

}