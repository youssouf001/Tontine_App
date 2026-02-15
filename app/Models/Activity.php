<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'action',
        'amount',
        'status',
        'status_color',
        'description'
    ];

    /**
     * Get the member that owns the activity.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the status color based on the status.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'success',
            'pending' => 'warning',
            'failed' => 'danger',
            default => 'secondary'
        };
    }
} 