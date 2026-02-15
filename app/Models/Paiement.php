<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'membre_id',
        'montant',
        'date_paiement',
        'mode_paiement',
        'reference',
        'commentaire',
        'created_by'
    ];

    protected $casts = [
        'date_paiement' => 'date',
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

    public function getModePaiementTextAttribute()
    {
        $modes = [
            'especes' => 'Espèces',
            'virement' => 'Virement',
            'cheque' => 'Chèque'
        ];

        return $modes[$this->mode_paiement] ?? $this->mode_paiement;
    }
} 