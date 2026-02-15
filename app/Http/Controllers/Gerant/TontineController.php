<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Tontine;

class TontineController extends Controller
{
    use AuthorizesRequests;
    /**
     * Affiche les membres validés d'une tontine (statut = 'valide')
     */
    public function membres(Tontine $tontine)
    {
        // Vérification d'accès manuelle (optionnel, à adapter selon ta logique d'accès)
        if ($tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès refusé');
        }
        // On charge uniquement les membres validés
        $membres = $tontine->membres()->wherePivot('statut', 'valide')->get();
        return view('gerant.tontines.membres', compact('tontine', 'membres'));
    }
    public function index()
    {
        $tontines = Tontine::where('gerant_id', auth()->id())
            ->with(['membresEnAttente'])
            ->latest()
            ->paginate(10);
        return view('gerant.tontines.index', compact('tontines'));
    }

    public function create()
    {
        return view('gerant.tontines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'frequence' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'nombre_membres' => 'required|integer|min:2',
            'statut' => 'required|string',
        ]);
        $tontine = Tontine::create($request->all() + ['gerant_id' => auth()->id()]);
        return redirect()->route('gerant.tontines.index')->with('success', 'Tontine créée avec succès.');
    }

    public function show(Tontine $tontine)
    {
        $this->authorize('view', $tontine);
        return view('gerant.tontines.show', compact('tontine'));
    }

    public function edit(Tontine $tontine)
    {
        $this->authorize('update', $tontine);
        return view('gerant.tontines.edit', compact('tontine'));
    }

    public function update(Request $request, Tontine $tontine)
    {
        $this->authorize('update', $tontine);
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'frequence' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
        ]);
        $tontine->update($request->all());
        return redirect()->route('gerant.tontines.index')->with('success', 'Tontine mise à jour avec succès.');

    }

    // Suppression de la duplication de la méthode membres()

    public function destroy(Tontine $tontine)
    {
        $this->authorize('delete', $tontine);
        $tontine->delete();
        return redirect()->route('gerant.tontines.index')->with('success', 'Tontine supprimée avec succès.');
    }
}
