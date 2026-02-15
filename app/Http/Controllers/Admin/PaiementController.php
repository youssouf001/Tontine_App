<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Member;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with(['member', 'gerant'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('paiements'));
    }

    public function create()
    {
        $members = Member::where('is_active', true)->get();
        return view('admin.paiements.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'statut' => 'required|in:en_attente,valide,refuse',
            'description' => 'nullable|string|max:255'
        ]);

        $paiement = Paiement::create($validated + [
            'gerant_id' => auth()->id()
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement créé avec succès.');
    }

    public function edit(Paiement $paiement)
    {
        $members = Member::where('is_active', true)->get();
        return view('admin.paiements.edit', compact('paiement', 'members'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'statut' => 'required|in:en_attente,valide,refuse',
            'description' => 'nullable|string|max:255'
        ]);

        $paiement->update($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement mis à jour avec succès.');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }

    public function overdue()
    {
        $paiementsEnRetard = Paiement::where('statut', 'en_attente')
            ->where('date_paiement', '<', now())
            ->with(['member', 'gerant'])
            ->latest()
            ->paginate(10);

        return view('admin.paiements.overdue', compact('paiementsEnRetard'));
    }
}
