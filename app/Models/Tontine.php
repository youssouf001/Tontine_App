<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    use HasFactory;

    /**
     * Gérant responsable de la tontine
     */
    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    /**
     * Membres en attente d'adhésion à cette tontine
     */
    public function membresEnAttente()
    {
        return $this->membres()->wherePivot('statut', 'en_attente');
    }

    /**
     * Les membres qui participent à cette tontine (relation many-to-many)
     */
    public function membres()
    {
        return $this->belongsToMany(Member::class, 'tontine_members', 'tontine_id', 'member_id')
            ->withPivot('statut', 'date_adhesion')
            ->withTimestamps();
    }

    /**
     * Sessions liées à cette tontine
     */
    public function sessions()
    {
        return $this->hasMany(\App\Models\Session::class);
    }

    protected $fillable = [
        'nom',
        'montant',
        'frequence',
        'date_debut',
        'date_fin',
        'statut',
        'gerant_id',
        'nombre_membres',
    ];
}
