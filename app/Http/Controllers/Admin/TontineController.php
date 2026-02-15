<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tontine;

class TontineController extends Controller
{
    public function index()
    {
        $tontines = Tontine::latest()->paginate(10);
        return view('admin.tontines.index', compact('tontines'));
    }

    public function create()
    {
        $gerants = \App\Models\User::role('gerant')->get();
        return view('admin.tontines.create', compact('gerants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'frequence' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
            'gerant_id' => 'nullable|exists:users,id',
        ]);
        $tontine = Tontine::create($request->all());
        return redirect()->route('admin.tontines.index')->with('success', 'Tontine créée avec succès.');
    }

    public function show(Tontine $tontine)
    {
        return view('admin.tontines.show', compact('tontine'));
    }

    public function edit(Tontine $tontine)
    {
        $gerants = \App\Models\User::role('gerant')->get();
        return view('admin.tontines.edit', compact('tontine', 'gerants'));
    }

    public function update(Request $request, Tontine $tontine)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'frequence' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|string',
            'gerant_id' => 'nullable|exists:users,id',
            'nombre_membres' => 'required|integer|min:2',
        ]);
        $tontine->update($request->all());
        return redirect()->route('admin.tontines.index')->with('success', 'Tontine mise à jour avec succès.');
    }

    public function destroy(Tontine $tontine)
    {
        $tontine->delete();
        return redirect()->route('admin.tontines.index')->with('success', 'Tontine supprimée avec succès.');
    }

    public function members(Tontine $tontine)
    {
        // À compléter selon votre logique métier
        return view('admin.tontines.members', compact('tontine'));
    }

    public function payments(Tontine $tontine)
    {
        // À compléter selon votre logique métier
        return view('admin.tontines.payments', compact('tontine'));
    }

    public function reports(Tontine $tontine)
    {
        // À compléter selon votre logique métier
        return view('admin.tontines.reports', compact('tontine'));
    }
}
