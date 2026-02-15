<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;
use App\Models\Member;

class TirageController extends Controller
{
    public function tirer($tourId)
    {
        // Vérifier que le tour appartient au gérant connecté
        $tour = Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })->with('participants')->findOrFail($tourId);

        // Empêcher un second tirage si un bénéficiaire existe déjà
        if ($tour->beneficiaire_id) {
            return back()->with('error', 'Un tirage a déjà été effectué pour ce tour.');
        }

        // Récupérer les membres déjà bénéficiaires (pour tous les tours si besoin)
        $beneficiaires = Tour::whereNotNull('beneficiaire_id')->pluck('beneficiaire_id')->toArray();

        // Récupérer les membres participants à ce tour qui n'ont jamais été bénéficiaires
        $eligibles = $tour->participants->filter(function($user) use ($beneficiaires) {
            return $user->member && !in_array($user->member->id, $beneficiaires);
        });

        if ($eligibles->isEmpty()) {
            return back()->with('error', 'Aucun membre éligible pour le tirage.');
        }

        // Tirage au sort
        $gagnant = $eligibles->random();

        // Marquer le bénéficiaire et terminer le tour
        $tour->beneficiaire_id = $gagnant->member->id;
        $tour->statut = 'termine';
        $tour->save();

        // Vérifier si tous les tours de la session ont un bénéficiaire
        $session = $tour->session; // Assure-toi que la relation existe dans le modèle Tour
        $allToursHaveBeneficiary = $session->tours()->whereNull('beneficiaire_id')->count() === 0;

        if ($allToursHaveBeneficiary) {
            $session->statut = 'terminee';
            $session->save();
        }

        return back()->with('success', 'Le bénéficiaire tiré est : ' . $gagnant->name);
    }
}
