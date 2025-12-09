<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'deliverable_id',
        'creator_id',
        'file_path',
        'file_type',
        'caption',
        'status',
        'feedback'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the deliverable this submission belongs to
     */
    public function deliverable()
    {
        return $this->belongsTo(Deliverable::class);
    }

    /**
     * Get the creator who made this submission
     */
    public function creator()
    {
        return $this->belongsTo(CampaignsUsers::class, 'creator_id');
    }

    public function contentSubmissionHistories()
    {
        return $this->hasMany(ContentSubmissionHistory::class)
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Scope for approved submissions
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for pending submissions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}