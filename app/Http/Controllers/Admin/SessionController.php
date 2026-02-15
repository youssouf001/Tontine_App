<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        // Afficher toutes les sessions, triées par date_debut (pas created_at)
        $sessions = \App\Models\Session::with('tontine')->orderBy('date_debut', 'desc')->get();
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        // On passe la liste des tontines pour la sélection
        $tontines = \App\Models\Tontine::all();
        return view('admin.sessions.create', compact('tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
            'description' => 'nullable|string',
            'tontine_id' => 'required|exists:tontines,id',
        ]);
        \App\Models\Session::create($request->all());
        return redirect()->route('admin.sessions.index')->with('success', 'Session créée avec succès.');
    }

    public function show($id)
    {
        // Afficher une session
        $session = \App\Models\Session::with('tontine', 'tours')->findOrFail($id);
        return view('gerant.sessions.show', compact('session'));
    }

    public function edit($id)
    {
        $session = \App\Models\Session::findOrFail($id);
        $tontines = \App\Models\Tontine::all();
        return view('admin.sessions.edit', compact('session', 'tontines'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
            'description' => 'nullable|string',
            'tontine_id' => 'required|exists:tontines,id',
        ]);
        $session = \App\Models\Session::findOrFail($id);
        $session->update($request->all());
        return redirect()->route('admin.sessions.index')->with('success', 'Session mise à jour avec succès.');
    }

    public function destroy($id)
    {
        // Supprimer une session
        // ...
        return redirect()->route('admin.sessions.index')->with('success', 'Session supprimée avec succès.');
    }

    public function members($id)
    {
        // Afficher les membres d'une session
        return view('admin.sessions.members');
    }

    public function payments($id)
    {
        // Afficher les paiements d'une session
        return view('admin.sessions.payments');
    }

    public function beneficiary($id)
    {
        // Afficher le bénéficiaire d'une session
        return view('admin.sessions.beneficiary');
    }
}
