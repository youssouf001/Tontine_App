<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'membre_id',
        'montant',
        'raison',
        'date_remboursement',
        'statut',
        'commentaire',
        'created_by'
    ];

    protected $casts = [
        'date_remboursement' => 'date',
        'montant' => 'decimal:2'
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function membre()
    {
        return $this->belongsTo(Member::class, 'membre_id');
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatutTextAttribute()
    {
        $statuts = [
            'en_attente' => 'En attente',
            'valide' => 'Validé',
            'rejete' => 'Rejeté'
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }
} 