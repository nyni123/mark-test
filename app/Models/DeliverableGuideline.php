<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliverableGuideline extends Model
{
    protected $table = 'deliverable_guidelines';

    protected $fillable = [
        'deliverable_id',
        'details',
        'type',
        'file',
        'file_type'
    ];

    protected $casts = [
        'content_approval_deadline' => 'date'
    ];

    /**
     * Get the deliverable that owns the guideline.
     */
    public function deliverable(): BelongsTo
    {
        return $this->belongsTo(Deliverable::class);
    }

    public function creators()
    {
        return $this->belongsToMany(CampaignsUsers::class, 'deliverable_guideline_creators', 'guideline_id', 'campaign_user_id')
                    ->withTimestamps();
    }
}