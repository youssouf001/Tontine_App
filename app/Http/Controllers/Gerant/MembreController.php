<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tontine;
use App\Models\User;

class MembreController extends Controller
{
    // Affiche les membres en attente pour une tontine donnée
    public function demandes($tontineId)
    {
        $tontine = Tontine::where('gerant_id', auth()->id())->findOrFail($tontineId);
        $membresEnAttente = $tontine->membresEnAttente;

        // Calculer les statistiques pour affichage
        $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
        $nbDemandesEnAttente = $membresEnAttente->count();
        $placesDisponibles = $tontine->nombre_membres - $nbMembresValides;

        return view('gerant.tontines.demandes', compact('tontine', 'membresEnAttente', 'nbMembresValides', 'nbDemandesEnAttente', 'placesDisponibles'));
    }

    // Accepter une demande d'adhésion
    public function accepter($tontineId, $userId)
    {
        $tontine = Tontine::where('gerant_id', auth()->id())->findOrFail($tontineId);

        // Vérifier si la tontine n'est pas déjà pleine
        $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
        if ($nbMembresValides >= $tontine->nombre_membres) {
            return back()->with('error', 'Impossible d\'accepter cette demande. La tontine est déjà complète avec ' . $tontine->nombre_membres . ' membres.');
        }

        $tontine->membres()->updateExistingPivot($userId, [
            'statut' => 'valide',
            'date_adhesion' => now(),
        ]);
        return back()->with('success', "Demande acceptée avec succès.");
    }

    // Refuser une demande d'adhésion
    public function refuser($tontineId, $userId)
    {
        $tontine = Tontine::where('gerant_id', auth()->id())->findOrFail($tontineId);
        $tontine->membres()->updateExistingPivot($userId, [
            'statut' => 'refuse',
            'date_adhesion' => null,
        ]);
        return back()->with('success', "Demande refusée.");
    }
}
