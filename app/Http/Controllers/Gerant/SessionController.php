<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\Tour;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        // Afficher uniquement les sessions liées aux tontines du gérant connecté
        $tontineIds = \App\Models\Tontine::where('gerant_id', auth()->id())->pluck('id');
        $sessions = \App\Models\Session::whereIn('tontine_id', $tontineIds)->orderBy('date_debut', 'desc')->get();
        return view('gerant.sessions.index', compact('sessions'));
    }

    public function create()
    {
        // Le gérant ne peut créer une session que pour ses propres tontines
        $tontines = \App\Models\Tontine::where('gerant_id', auth()->id())->get();
        return view('gerant.sessions.create', compact('tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
            'tontine_id' => 'required|exists:tontines,id',
        ]);
        // Vérifier que la tontine appartient bien au gérant
        $tontine = \App\Models\Tontine::where('gerant_id', auth()->id())->findOrFail($request->tontine_id);
        \App\Models\Session::create($request->all());
        return redirect()->route('gerant.sessions.index')->with('success', 'Session créée avec succès.');
    }
    public function show($id)
    {
        // Afficher une session
        $session = Session::with('tours')->findOrFail($id);

        return view('gerant.sessions.show', compact('session'));
    }

    public function edit($id)
    {
        $session = \App\Models\Session::findOrFail($id);
        $tontines = \App\Models\Tontine::all();
        return view('gerant.sessions.edit', compact('session', 'tontines'));
    }

    public function update(Request $request, $id)
    {
        // Mettre à jour une session
        // ...
        return redirect()->route('gerant.sessions.index')->with('success', 'Session mise à jour avec succès.');
    }

    public function destroy($id)
    {
        // Supprimer une session
        // ...
        return redirect()->route('gerant.sessions.index')->with('success', 'Session supprimée avec succès.');
    }

    public function members($id)
    {
        // Afficher les membres d'une session
        return view('gerant.sessions.members');
    }

    public function payments($id)
    {
        // Afficher les paiements d'une session
        return view('gerant.sessions.payments');
    }

    public function beneficiary($id)
    {
        // Afficher le bénéficiaire d'une session
        return view('gerant.sessions.beneficiary');
    }
}
