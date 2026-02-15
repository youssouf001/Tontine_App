<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PretController extends Controller
{
    public function index()
    {
        // Afficher la liste des prêts
        return view('gerant.prets.index');
    }

    public function create()
    {
        // Formulaire de création
        return view('gerant.prets.create');
    }

    public function store(Request $request)
    {
        // Enregistrer un nouveau prêt
        // ...
        return redirect()->route('gerant.prets.index')->with('success', 'Prêt créé avec succès.');
    }

    public function show($id)
    {
        // Afficher un prêt
        return view('gerant.prets.show');
    }

    public function edit($id)
    {
        // Formulaire d'édition
        return view('gerant.prets.edit');
    }

    public function update(Request $request, $id)
    {
        // Mettre à jour un prêt
        // ...
        return redirect()->route('gerant.prets.index')->with('success', 'Prêt mis à jour avec succès.');
    }

    public function destroy($id)
    {
        // Supprimer un prêt
        // ...
        return redirect()->route('gerant.prets.index')->with('success', 'Prêt supprimé avec succès.');
    }

    public function enCours()
    {
        // Prêts en cours
        return view('gerant.prets.en_cours');
    }

    public function termines()
    {
        // Prêts terminés
        return view('gerant.prets.termines');
    }

    public function enRetard()
    {
        // Prêts en retard
        return view('gerant.prets.en_retard');
    }

    public function remboursements($pretId)
    {
        // Afficher les remboursements d'un prêt
        return view('gerant.prets.remboursements');
    }

    public function storeRemboursement(Request $request, $pretId)
    {
        // Enregistrer un remboursement
        // ...
        return redirect()->route('gerant.prets.show', $pretId)->with('success', 'Remboursement enregistré avec succès.');
    }
}
