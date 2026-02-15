<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaiementController extends Controller
{
    /**
     * Affiche la liste des paiements
     */
    public function index()
    {
        // Récupérer les IDs des tontines du gérant connecté
        $tontineIds = \App\Models\Tontine::where('gerant_id', auth()->id())->pluck('id');
        // Récupérer les paiements liés à ces tontines via les tours
        $paiements = \App\Models\Paiement::whereHas('tour', function($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })
        ->with(['membre', 'tour'])
        ->latest('date_paiement')
        ->paginate(10);
        return view('gerant.paiements.index', compact('paiements'));
    }

    /**
     * Valider un paiement
     */
    public function valider($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->statut = 'valide';
        $paiement->save();
        return back()->with('success', 'Paiement validé.');
    }

    /**
     * Refuser un paiement
     */
    public function refuser($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->statut = 'rejete';
        $paiement->save();
        return back()->with('success', 'Paiement refusé.');
    }
}
