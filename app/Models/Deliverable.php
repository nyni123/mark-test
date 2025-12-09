<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Campaigns;
use App\Models\DeliverableCreator;
use App\Models\DeliverableGuideline;
use App\Models\DeliverableBudget;
use App\Models\ContentSubmission;
use App\Models\CampaignsUsers;
use Carbon\Carbon;

class Deliverable extends Model
{
    use HasFactory;

    protected $table = 'deliverables';

    protected $fillable = [
        'campaign_id',
        'name',
        'launch_date',
        'launch_time',
        'created_by',
        'status'
    ];

    protected $casts = [
        'launch_date' => 'date',
        'launch_time' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'status' => 'string'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_LATE = 'late';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_IN_PROGRESS = 'in_progress';

    /**
     * Get the campaign that owns the deliverable.
     */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaigns::class);
    }

    /**
     * Get the user who created the deliverable.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all creators for the deliverable through pivot table.
     */
    public function deliverableCreators(): HasMany
    {
        return $this->hasMany(DeliverableCreator::class);
    }

    /**
     * Get all users (creators) for this deliverable.
     */
    public function creators(): BelongsToMany
    {
        return $this->belongsToMany(CampaignsUsers::class, 'deliverable_creators', 'deliverable_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Get the guidelines for the deliverable.
     */
    public function deliverableGuidelines(): HasMany
    {
        return $this->hasMany(DeliverableGuideline::class);
    }

    public function deliverableBudgets()
    {
        return $this->hasMany(DeliverableBudget::class);
    }

    public function contentApprovals(): HasMany
    {
        return $this->hasMany(ContentSubmission::class);
    }
}
