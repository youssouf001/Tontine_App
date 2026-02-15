<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'is_active',
        'photo',
        'last_login_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // Relations
    public function tours()
    {
        return $this->hasMany(Tour::class, 'gerant_id');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'gerant_id');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'manager_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'user_id');
    }

    // Accesseurs et Mutateurs
    public function getPhotoUrlAttribute()
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('assets/images/default-avatar.png');
    }

    // Méthodes de vérification des rôles
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isManager()
    {
        return $this->hasRole('manager');
    }

    public function isGerant()
    {
        return $this->hasRole('gerant');
    }

    public function isMember()
    {
        return $this->hasRole('member');
    }

    // Scopes
    public function scopeManagers($query)
    {
        return $query->role('manager');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Autres relations
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function tontines()
    {
        return $this->hasMany(Tontine::class, 'gerant_id');
    }

    // Méthodes utilitaires
    public function hasPermissionTo($permission)
    {
        // Corrigé : éviter la récursion infinie
        // Si vous utilisez le package Spatie, décommentez la ligne suivante :
        // return parent::hasPermissionTo($permission);
        // Sinon, implémentez ici la logique de vérification de permission
        return false; // À adapter selon votre logique
    }

    public function createMember(array $attributes)
    {
        return $this->member()->create($attributes + [
            'is_active' => true,
            'email' => $this->email
        ]);
    }

    public function recordLogin()
    {
        $this->update(['last_login_at' => now()]);
    }
}