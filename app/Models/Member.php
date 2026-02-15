<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    // La relation paiements() est déjà définie ci-dessous
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'photo',
        'is_active',
        'contribution_amount',
        'contribution_frequency',
        'archive_reason'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'contribution_amount' => 'decimal:2',
    ];

    /**
     * Get the member's full name.
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the member's photo URL.
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return null;
    }

    /**
     * Get the activities for the member.
     */
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * Scope a query to only include active members.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive members.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Les tontines auxquelles le membre participe.
     */
    public function tontines()
    {
        return $this->belongsToMany(Tontine::class, 'tontine_members')
            ->withPivot('statut', 'date_adhesion')
            ->withTimestamps();
    }

    /**
     * Relation : les paiements du membre
     */
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'membre_id');
    }
}
