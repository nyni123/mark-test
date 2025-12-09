<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Deliverable;


class Campaigns extends Model
{
    use HasFactory;

    protected $table = 'campaigns';
    protected $fillable = [
        'campaign_name',
        'created_by',
        'description',
        'launch_date',
        'status'
    ];

    protected $casts = [
        'launch_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the users assigned to the campaign.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'campaigns_users', 'campaign_id', 'id')
                    ->withTimestamps();
    }

    /**
     * Get the creators assigned to the campaign.
     */
    public function creators(): HasMany
    {
        return $this->hasMany(CampaignsUsers::class, 'campaign_id');
    }

    /**
     * Get the deliverables for the campaign.
     */
    public function deliverables(): HasMany
    {
        return $this->hasMany(Deliverable::class, 'campaign_id');
    }

    /**
     * Get total budget for the campaign
     */
    public function totalBudget()
    {
        return $this->hasMany(Deliverable::class, 'campaign_id')
                    ->join('deliverable_budgets', 'deliverables.id', '=', 'deliverable_budgets.deliverable_id')
                    ->sum('deliverable_budgets.price');
    }

    /**
     * Get completion rate for the campaign
     */
    public function completionRate()
    {
        $total = $this->deliverables()->count();
        if ($total === 0) return 0;

        $completed = $this->deliverables()
                         ->where('status', Deliverable::STATUS_COMPLETED)
                         ->count();

        return ($completed / $total) * 100;
    }

    /**
     * Scope for active campaigns
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Get all notifications related to this campaign
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }
}