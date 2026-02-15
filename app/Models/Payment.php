<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id',
        'tour_id',
        'amount',
        'payment_date',
        'payment_method',
        'status',
        'description',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // Relations
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    // Scopes
    public function scopeOverdue($query)
    {
        return $query->where('status', 'pending')
            ->where('payment_date', '<', now());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Accessors & Mutators
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2, ',', ' ') . ' FCFA';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'completed' => '<span class="badge bg-success">Complété</span>',
            'pending' => '<span class="badge bg-warning">En attente</span>',
            'failed' => '<span class="badge bg-danger">Échoué</span>',
            default => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }
} 