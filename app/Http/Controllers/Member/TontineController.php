<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tour;
use App\Models\Paiement;

class TontineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Afficher toutes les tontines disponibles (pas seulement celles où le membre participe)
        $tontines = \App\Models\Tontine::with('membres')->latest()->paginate(10);
        return view('member.tontines.index', compact('tontines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('member.tours.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:1000',
            'description' => 'nullable|string',
            'date_debut' => 'required|date|after:today',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        $tour = Tour::create([
            'nom' => $request->nom,
            'montant' => $request->montant,
            'description' => $request->description,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'statut' => 'en_cours',
            'gerant_id' => Auth::id()
        ]);

        // Ajouter le créateur comme participant
        $tour->participants()->attach(Auth::id());

        return redirect()->route('member.tontines.show', $tour)
            ->with('success', 'Tontine créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tour $tour)
    {
        $user = Auth::user();
        
        // Vérifier si l'utilisateur est participant
        if (!$tour->participants->contains($user->id)) {
            abort(403, 'Accès non autorisé.');
        }
        
        // Récupérer les paiements de l'utilisateur pour ce tour
        $paiements = Paiement::where('tour_id', $tour->id)
            ->where('membre_id', $user->id)
            ->latest()
            ->get();
        
        return view('member.tours.show', compact('tour', 'paiements'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tour $tour)
    {
        if ($tour->gerant_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('member.tours.edit', compact('tour'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tour $tour)
    {
        if ($tour->gerant_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric|min:1000',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        $tour->update([
            'nom' => $request->nom,
            'montant' => $request->montant,
            'description' => $request->description,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return redirect()->route('member.tontines.show', $tour)
            ->with('success', 'Tontine mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tour $tour)
    {
        if ($tour->gerant_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $tour->delete();

        return redirect()->route('member.tontines.index')
            ->with('success', 'Tontine supprimée avec succès.');
    }
}
