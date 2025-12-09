<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliverableBudget extends Model
{
    protected $fillable = [
        'deliverable_id',
        'name',
        'price',
        'creator_id'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    public function deliverable()
    {
        return $this->belongsTo(Deliverable::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class);
    }
}