<?php

namespace App\Http\Controllers;

use App\Models\Tontine;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TontineMemberController extends Controller
{
    // Un membre demande à rejoindre une tontine
    public function demanderAdhesion($tontineId)
    {
        $tontine = Tontine::findOrFail($tontineId);
        $member = Auth::user()->member;

        // Vérifier si le membre a déjà une demande en cours
        $demandeExistante = $tontine->membres()->where('member_id', $member->id)->first();
        if ($demandeExistante) {
            if ($demandeExistante->pivot->statut === 'en_attente') {
                return back()->with('error', 'Vous avez déjà une demande d\'adhésion en attente pour cette tontine.');
            } elseif ($demandeExistante->pivot->statut === 'valide') {
                return back()->with('error', 'Vous êtes déjà membre de cette tontine.');
            }
        }

        // Vérifier si la tontine est déjà pleine (membres validés + demandes en attente)
        $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
        $nbDemandesEnAttente = $tontine->membres()->wherePivot('statut', 'en_attente')->count();
        $totalDemandes = $nbMembresValides + $nbDemandesEnAttente;

        if ($totalDemandes >= $tontine->nombre_membres) {
            return back()->with('error', 'Cette tontine est déjà complète. Le nombre maximum de membres (' . $tontine->nombre_membres . ') a été atteint.');
        }

        $tontine->membres()->syncWithoutDetaching([
            $member->id => [
                'statut' => 'en_attente',
                'date_adhesion' => now(),
            ]
        ]);
        return back()->with('success', 'Demande d\'adhésion envoyée avec succès.');
    }

    // Le gérant valide la demande d'un membre
    public function valider($tontineId, $memberId)
    {
        $tontine = Tontine::findOrFail($tontineId);

        // Vérifier que le gérant est bien le propriétaire de la tontine
        if ($tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier si la tontine n'est pas déjà pleine
        $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
        if ($nbMembresValides >= $tontine->nombre_membres) {
            return back()->with('error', 'Impossible d\'accepter cette demande. La tontine est déjà complète avec ' . $tontine->nombre_membres . ' membres.');
        }

        $tontine->membres()->updateExistingPivot($memberId, [
            'statut' => 'valide',
            'date_adhesion' => now(),
        ]);
        return back()->with('success', 'Membre validé avec succès.');
    }

    // Le gérant refuse la demande d'un membre
    public function refuser($tontineId, $memberId)
    {
        $tontine = Tontine::findOrFail($tontineId);

        // Vérifier que le gérant est bien le propriétaire de la tontine
        if ($tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $tontine->membres()->updateExistingPivot($memberId, [
            'statut' => 'refuse',
            'date_adhesion' => null,
        ]);
        return back()->with('success', 'Demande refusée.');
    }
}
