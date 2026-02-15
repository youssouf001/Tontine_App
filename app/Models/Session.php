<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Session extends Model
{
    use HasFactory;

    protected $table = 'tontine_sessions';

    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
        'statut',
        'description',
        'tontine_id',
    ];

    public function tontine()
    {
        return $this->belongsTo(\App\Models\Tontine::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    /**
     * Relation many-to-many avec Member (table pivot session_member ou session_members)
     */
    public function membres()
    {
        // Adapter le nom de la table pivot si besoin (par défaut : session_member)
        return $this->belongsToMany(\App\Models\Member::class, 'session_member');
    }
}
