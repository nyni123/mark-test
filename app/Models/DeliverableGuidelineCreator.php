<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliverableGuidelineCreator extends Model
{
    protected $table = 'deliverable_guideline_creators';

    protected $fillable = [
        'guideline_id',
        'campaign_user_id'
    ];

    /**
     * Get the guideline that this creator is associated with.
     */
    public function guideline(): BelongsTo
    {
        return $this->belongsTo(DeliverableGuideline::class, 'guideline_id');
    }

    /**
     * Get the campaign user (creator) associated with this record.
     */
    public function campaignUser(): BelongsTo
    {
        return $this->belongsTo(CampaignsUsers::class, 'campaign_user_id');
    }
} 