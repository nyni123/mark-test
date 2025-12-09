<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignCreatorFavorite extends Model
{
    protected $table = 'campaign_creator_favorites';

    protected $fillable = [
        'campaign_id',
        'campaign_user_id',
        'favorited_by'
    ];

     /**
     * Get the campaign this favorite belongs to
     */
    public function campaign()
    {
        return $this->belongsTo(Campaigns::class);
    }

    /**
     * Get the campaign user that was favorited
     */
    public function campaignUser()
    {
        return $this->belongsTo(CampaignsUsers::class, 'campaign_user_id');
    }

    /**
     * Get the user who favorited
     */
    public function favoritedBy()
    {
        return $this->belongsTo(User::class, 'favorited_by');
    }

    /**
     * Check if a campaign user is favorited by a specific user
     */
    public static function isFavorited($campaignUserId, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        
        return static::where([
            'campaign_user_id' => $campaignUserId,
            'favorited_by' => $userId
        ])->exists();
    }
} 