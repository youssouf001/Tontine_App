<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tour extends Model
{
    use HasFactory;

    /**
     * Retourne le prochain bénéficiaire du tour (ordre croissant, statut en_attente)
     */
    public function prochainBeneficiaire()
    {
        return $this->participants()
            ->wherePivot('statut', 'en_attente')
            ->orderBy('pivot_ordre')
            ->first();
    }

    protected $fillable = [
        'nom',
        'description',
        'montant',
        'nombre_participants',
        'date_debut',
        'date_fin',
        'statut',
        'created_by',
        'session_id',
        'created_by',
        'tontine_id'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant' => 'decimal:2'
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'tour_participants', 'tour_id', 'user_id')
            ->withPivot('ordre', 'date_paiement', 'statut')
            ->withTimestamps();
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }

    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function beneficiaire()
    {
        return $this->belongsTo(Member::class, 'beneficiaire_id');
    }

    public function paiements()
    {
        return $this->hasMany(\App\Models\Paiement::class, 'tour_id');
    }
}
