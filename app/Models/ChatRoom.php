<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    protected $fillable = ['admin_id', 'creator_id', 'name', 'is_active'];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function creator()
    {
        return $this->belongsTo(CampaignsUsers::class, 'creator_id')
            ->select(['id', 'name', 'profile_image', 'is_online', 'last_seen_at']);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->orderBy('created_at', 'asc');
    }

    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class)->latest();
    }

    public function unreadCount()
    {
        return $this->messages()
            ->where('is_read', false)
            ->where('sender_id', '!=', auth()->id())
            ->count();
    }

    public function getCreatorStatusAttribute()
    {
        return $this->creator->is_online 
            ? 'online'
            : ($this->creator->last_seen_at 
                ? 'Last seen ' . $this->creator->last_seen_at->diffForHumans() 
                : 'offline');
    }
}