<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSubmissionHistory extends Model
{
    protected $fillable = [
        'content_submission_id',
        'status',
        'feedback',
        'file_path',
        'caption',
        'updated_by',
        'updated_by_type'
    ];

    public function submission()
    {
        return $this->belongsTo(ContentSubmission::class, 'content_submission_id');
    }

    public function updatedByUser()
    {
        if ($this->updated_by_type === 'admin') {
            return $this->belongsTo(User::class, 'updated_by');
        } else {
            return $this->belongsTo(CampaignsUsers::class, 'updated_by');
        }
    }
}