<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient_id',
        'recipient_type',
        'sender_id',
        'sender_type',
        'type',
        'title',
        'message',
        'link',
        'data',
        'is_read'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
    ];

    /**
     * Get the admin sender of the notification.
     */
    public function adminSender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the creator sender of the notification.
     */
    public function creatorSender()
    {
        return $this->belongsTo(CampaignsUsers::class, 'sender_id');
    }

    /**
     * Get the admin recipient of the notification.
     */
    public function adminRecipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * Get the creator recipient of the notification.
     */
    public function creatorRecipient()
    {
        return $this->belongsTo(CampaignsUsers::class, 'recipient_id');
    }

    // Scope for getting recipient's notifications
    public function scopeForRecipient($query, $recipientId, $recipientType)
    {
        return $query->where('recipient_id', $recipientId)
                     ->where('recipient_type', $recipientType);
    }
    
    // Scope for getting sender's sent notifications
    public function scopeFromSender($query, $senderId, $senderType)
    {
        return $query->where('sender_id', $senderId)
                     ->where('sender_type', $senderType);
    }
}