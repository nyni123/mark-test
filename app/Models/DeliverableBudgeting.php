<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliverableBudgeting extends Model
{
    use HasFactory;

    protected $table = 'deliverable_budgeting';

    protected $fillable = [
        'deliverable_id',
        'creator_id',
        'price',
        'extra_cost',
        'total_amount'
    ];

    public function deliverable()
    {
        return $this->belongsTo(Deliverable::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
