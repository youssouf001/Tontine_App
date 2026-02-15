<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Paiement;

class TourController extends Controller
{
    /**
     * Affiche la liste des tours
     */
    public function index()
    {
        // Filtrer les tours par gérant connecté
        $tours = Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })
            ->withCount('participants')
            ->with(['participants' => function ($query) {
                $query->latest();
            }])
            ->latest('date_debut')
            ->paginate(10);

        // Statistiques des tours du gérant connecté
        $totalTours = Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })->count();

        $activeTours = Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })->where('date_fin', '>=', now())->count();

        $completedTours = Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })->where('date_fin', '<', now())->count();

        return view('gerant.tours.index', compact(
            'tours',
            'totalTours',
            'activeTours',
            'completedTours'
        ));
    }
    /**
     * Affiche le formulaire de création d'un tour
     */
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $users = \App\Models\User::all(); // Ou filtre selon tes besoins
        $sessions = \App\Models\Session::whereHas('tontine', function ($q) {
            $q->where('gerant_id', auth()->id());
        })->get();
        return view('gerant.tours.create', compact('users', 'sessions'));
    }

    /**
     * Stocke un nouveau tour
     */
    public function store(Request $request)
    {
        \Log::info('Entrée dans la fonction store du TourController', ['data' => $request->all()]);
        $request->validate([
            'nom' => 'required|string|max:255',
            'session_id' => 'required|exists:tontine_sessions,id',
            'description' => 'nullable|string',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut'
        ]);

        try {
            DB::beginTransaction();
            $session = \App\Models\Session::findOrFail($request->session_id);

            // Vérifier que la session appartient à une tontine du gérant connecté
            if (!$session->tontine || $session->tontine->gerant_id !== auth()->id()) {
                \Log::warning('Tentative d\'accès à une session non autorisée', ['session_id' => $request->session_id, 'gerant_id' => auth()->id()]);
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['error' => "Vous n'êtes pas autorisé à créer un tour pour cette session."]);
            }

            // Vérifier que la session a une tontine et des membres
            if (!$session->tontine->membres || $session->tontine->membres->isEmpty()) {
                \Log::warning('Session sans tontine ou membres', ['session_id' => $request->session_id]);
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['error' => "La session sélectionnée n'a pas de tontine ou la tontine n'a pas de membres."]);
            }

            $members = $session->tontine->membres;

            $tour = Tour::create([
                'nom' => $request->nom,
                'description' => $request->description,
                'montant' => $request->montant,
                'nombre_participants' => $members->count(),
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'session_id' => $request->session_id,
                'tontine_id' => $session->tontine_id,
                'created_by' => auth()->id()
            ]);

            // Ajouter tous les membres comme participants et créer un paiement pour chacun
            foreach ($members as $index => $member) {
                // Ajout dans la table de liaison tour_participants
                $tour->participants()->attach($member->user_id, ['ordre' => $index + 1]);
            }

            DB::commit();
            \Log::info('Tour créé avec succès', ['tour_id' => $tour->id]);

            return redirect()->route('gerant.tours.index')->with('success', 'Tour créé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erreur lors de la création du tour', ['exception' => $e->getMessage()]);
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création du tour : ' . $e->getMessage()]);
        }
    }
    /**
     * Affiche le formulaire d'édition d'un tour
     */
    public function edit(Tour $tour)
    {
        // Vérifier que le tour appartient au gérant connecté
        if ($tour->tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $users = \App\Models\User::all(); // Ou filtre selon tes besoins
        return view('gerant.tours.edit', compact('tour', 'users'));
    }
    /**
     * Met à jour un tour
     */
    public function update(Request $request, Tour $tour)
    {
        // Vérifier que le tour appartient au gérant connecté
        if ($tour->tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'montant' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        try {
            DB::beginTransaction();

            $tour->update($request->only(['nom', 'montant', 'date_debut', 'date_fin']));

            // Mettre à jour la date des paiements liés à ce tour si besoin
            foreach (($tour->paiements ?? []) as $paiement) {
                $paiement->date_paiement = $tour->date_debut;
                $paiement->save();
            }

            DB::commit();

            return redirect()->route('gerant.tours.index')->with('success', 'Tour mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    /**
     * Archive un tour
     */
    public function archive(Tour $tour)
    {
        // Vérifier que le tour appartient au gérant connecté
        if ($tour->tontine->gerant_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        try {
            $tour->archived = true;
            $tour->save();

            return redirect()->route('gerant.tours.index')->with('success', 'Tour archivé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erreur lors de l\'archivage du tour.']);
        }
    }

    public function show($id)
    {
        $tour = \App\Models\Tour::whereHas('tontine', function ($query) {
            $query->where('gerant_id', auth()->id());
        })->with('participants')->findOrFail($id);

        // Récupérer les paiements pour cette tour (modèle français)
        $paiements = \App\Models\Paiement::where('tour_id', $tour->id)->get()->keyBy('membre_id');

        // Pour chaque participant, on regarde s'il a payé ou non
        $participants = $tour->participants->map(function ($user) use ($paiements) {
            $member = \App\Models\Member::where('user_id', $user->id)->first();
            $paiement = $member ? $paiements->get($member->id) : null;
            return [
                'user' => $user,
                'member' => $member,
                'paiement' => $paiement,
                'a_paye' => $paiement && $paiement->statut === 'valide',
            ];
        });

        // Montant total payé
        $montant_paye = $paiements->where('statut', 'valide')->sum('montant');
        $montant_total = $tour->montant * $tour->nombre_participants;
        $montant_restant = $montant_total - $montant_paye;

        return view('gerant.tours.show', compact('tour', 'participants', 'montant_paye', 'montant_restant', 'montant_total'));
    }
}
