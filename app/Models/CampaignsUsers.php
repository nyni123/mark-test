<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Deliverable;
use App\Models\Campaigns;
use App\Models\DeliverableCreator;
use App\Models\DeliverableGuideline;
use App\Models\DeliverableBudget;
class CampaignsUsers extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = 'campaigns_users';

    protected $fillable = [
        'campaign_id',
        'name',
        'email',
        'profile_image',
        'status',
        'password',
        'is_online',
        'last_seen_at',
        'created_by',
        'parent_campaign_user_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'status' => 'string',
        'is_online' => 'boolean',
        'last_seen_at' => 'datetime'
    ];

    /**
     * Get the campaign assignments for this creator
     */
    public function campaignAssignments()
    {
        return $this->hasMany(CampaignCreator::class, 'creator_id');
    }

    /**
     * Get the deliverable assignments for this creator
     */
    public function deliverableAssignments()
    {
        return $this->hasMany(DeliverableCreator::class, 'user_id');
    }

    /**
     * Get all deliverables assigned to this creator through assignments
     */
    public function deliverables(): BelongsToMany
    {
        return $this->belongsToMany(Deliverable::class, 'deliverable_creators', 'user_id', 'deliverable_id')
                    ->withPivot(['id'])
                    ->withTimestamps();
    }

    /**
     * Get all campaigns assigned to this creator through assignments
     */
    public function campaigns()
    {
        return $this->belongsToMany(Campaigns::class, 'campaign_creator', 'creator_id', 'campaign_id')
                    ->withPivot('completed')
                    ->withTimestamps();
                    
    }

    /**
     * Get all content submissions by this creator
     */
    public function contentSubmissions()
    {
        return $this->hasMany(ContentSubmission::class, 'creator_id');
    }

    /**
     * Get all deliverable budgets for this creator
     */
    public function deliverableBudgets()
    {
        return $this->hasMany(DeliverableBudget::class, 'creator_id');
    }

    /**
     * Get all guidelines assigned to this creator
     */
    public function guidelines()
    {
        return $this->belongsToMany(DeliverableGuideline::class, 'deliverable_guideline_creators', 
            'campaign_user_id', 'guideline_id')
            ->withTimestamps();
    }

    /**
     * Get favorites by admins
     */
    public function favorites()
    {
        return $this->hasMany(CampaignCreatorFavorite::class, 'campaign_user_id');
    }

    /**
     * Get chat messages sent by this creator
     */
    public function chatMessages()
    {
        return $this->morphMany(ChatMessage::class, 'sender');
    }

    /**
     * Get notifications for this creator
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'recipient');
    }

    /**
     * Get sent notifications
     */
    public function sentNotifications()
    {
        return $this->morphMany(Notification::class, 'sender');
    }

    /**
     * Scope for active creators
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function updateOnlineStatus($status)
    {
        $this->update([
            'is_online' => $status === true,
            'last_seen_at' => now()
        ]);
    }
}