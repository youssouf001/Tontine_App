<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Tour;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaiementController extends Controller
{
    public function __construct()
    {
        // Le middleware auth est déjà appliqué au niveau des routes
    }

    public function index()
    {
        try {
            $paiements = Paiement::with(['tour', 'membre'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('payments.index', compact('paiements'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des paiements: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la récupération des paiements.');
        }
    }

    public function create()
    {
        try {
            $tours = Tour::where('statut', 'en_cours')->get();
            $membres = Member::where('is_active', true)->get();
            
            return view('paiements.create', compact('tours', 'membres'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire de paiement: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du formulaire.');
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'tour_id' => 'required|exists:tours,id',
                'membre_id' => 'required|exists:membres,id',
                'montant' => 'required|numeric|min:0',
                'date_paiement' => 'required|date',
                'mode_paiement' => 'required|in:especes,virement,cheque',
                'reference' => 'nullable|string|max:255',
                'commentaire' => 'nullable|string|max:1000',
            ]);

            $paiement = new Paiement();
            $paiement->tour_id = $request->tour_id;
            $paiement->membre_id = $request->membre_id;
            $paiement->montant = $request->montant;
            $paiement->date_paiement = $request->date_paiement;
            $paiement->mode_paiement = $request->mode_paiement;
            $paiement->reference = $request->reference;
            $paiement->commentaire = $request->commentaire;
            $paiement->created_by = Auth::id();
            $paiement->save();

            return redirect()->route('payments.index')
                ->with('success', 'Le paiement a été enregistré avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'enregistrement du paiement: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l\'enregistrement du paiement.');
        }
    }

    public function show(Paiement $paiement)
    {
        try {
            return view('paiements.show', compact('paiement'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'affichage du paiement: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'affichage du paiement.');
        }
    }

    public function overdue()
    {
        try {
            $paiements = Paiement::with(['tour', 'membre'])
                ->whereHas('tour', function($query) {
                    $query->where('date_echeance', '<', now());
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('paiements.overdue', compact('paiements'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des paiements en retard: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la récupération des paiements en retard.');
        }
    }

    public function edit(Paiement $paiement)
    {
        try {
            $tours = Tour::where('statut', 'en_cours')->get();
            $membres = Member::where('is_active', true)->get();
            
            return view('paiements.edit', compact('paiement', 'tours', 'membres'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire d\'édition: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du formulaire d\'édition.');
        }
    }

    public function update(Request $request, Paiement $paiement)
    {
        try {
            $request->validate([
                'tour_id' => 'required|exists:tours,id',
                'membre_id' => 'required|exists:membres,id',
                'montant' => 'required|numeric|min:0',
                'date_paiement' => 'required|date',
                'mode_paiement' => 'required|in:especes,virement,cheque',
                'reference' => 'nullable|string|max:255',
                'commentaire' => 'nullable|string|max:1000',
            ]);

            $paiement->tour_id = $request->tour_id;
            $paiement->membre_id = $request->membre_id;
            $paiement->montant = $request->montant;
            $paiement->date_paiement = $request->date_paiement;
            $paiement->mode_paiement = $request->mode_paiement;
            $paiement->reference = $request->reference;
            $paiement->commentaire = $request->commentaire;
            $paiement->updated_by = Auth::id();
            $paiement->save();

            return redirect()->route('payments.index')
                ->with('success', 'Le paiement a été mis à jour avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour du paiement: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour du paiement.');
        }
    }

    public function destroy(Paiement $paiement)
    {
        try {
            $paiement->delete();
            return redirect()->route('payments.index')
                ->with('success', 'Le paiement a été supprimé avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression du paiement: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la suppression du paiement.');
        }
    }
} 