<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaiementController extends Controller
{
    /**
     * Affiche la liste des paiements du membre connecté
     */
    public function index()
    {
        $user = auth()->user();
        $member = $user->member;

        // Si l'utilisateur n'a pas de membre associé, essayer de relier un membre existant ou en créer un
        if (!$member) {
            $existing = \App\Models\Member::where('phone', $user->phone)
                ->orWhere('email', $user->email)
                ->first();
            if ($existing) {
                $existing->user_id = $user->id;
                $existing->save();
            } else {
                // Si l'utilisateur n'a pas de membre associé et que les données nécessaires sont manquantes, afficher une erreur
                if (empty($user->phone)) {
                    return redirect()->route('member.profile.edit')
                        ->with('error', "Veuillez compléter votre profil avec un numéro de téléphone avant d'accéder à vos paiements.");
                }
                $user->createMember([
                    'first_name' => explode(' ', $user->name)[0] ?? $user->name,
                    'last_name' => explode(' ', $user->name)[1] ?? '',
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'address' => $user->address ?? '',
                ]);
            }
            $member = $user->member;
        }

        $paiements = Paiement::where('membre_id', $member->id)
            ->with(['membre', 'tour'])
            ->latest()
            ->paginate(10);

        // Récupérer les paiements en attente pour ce membre
        $paiementsEnAttente = Paiement::where('membre_id', auth()->user()->member->id)
            ->where('statut', 'en_attente')
            ->count();

        $paiementsEnAttenteList = Paiement::where('membre_id', auth()->user()->member->id)
            ->where('statut', 'en_attente')
            ->with('tour')
            ->get();

        // Récupérer les tours en cours auxquels le membre participe
        $toursAPayer = \App\Models\Tour::whereHas('participants', function($q) use ($member) {
            $q->where('users.id', $member->user_id);
        })
        ->where('date_fin', '>=', now())
        ->get()
        ->filter(function($tour) use ($member) {
            // Vérifier si le membre a déjà fait un paiement pour ce tour
            return !\App\Models\Paiement::where('tour_id', $tour->id)
                ->where('membre_id', $member->id)
                ->exists();
        });

        $toursRelance = $toursAPayer->filter(function($tour) {
            // Relance si la date de fin est dans 3 jours ou moins
            return Carbon::parse($tour->date_fin)->diffInDays(now(), false) >= -3;
        });

        return view('paiements.index', compact(
            'paiements',
            'paiementsEnAttente',
            'paiementsEnAttenteList',
            'toursAPayer',
            'toursRelance'
        ));
    }

    /**
     * Affiche les détails d'un paiement spécifique
     */
    public function show(Paiement $paiement)
    {
        $user = auth()->user();

        // Si l'utilisateur n'a pas de membre associé, en créer un
        if (!$user->member) {
            $user->createMember([
                'first_name' => explode(' ', $user->name)[0] ?? $user->name,
                'last_name' => explode(' ', $user->name)[1] ?? '',
                'phone' => $user->phone ?? '',
                'email' => $user->email,
                'address' => $user->address ?? '',
            ]);
        }

        // Vérifier que le paiement appartient bien au membre connecté
        if ($paiement->membre_id !== $user->member->id) {
            abort(403, 'Accès non autorisé.');
        }

        $paiement->load(['membre', 'tour']);

        return view('member.paiements.show', compact('paiement'));
    }

    public function create()
    {
        $tours = Tour::all();
        return view('paiements.create', compact('tours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:1000',
            'mode_paiement' => 'required|in:especes,virement,cheque',
        ]);

        $paiement = Paiement::create([
            'membre_id' => auth()->user()->member->id,
            'tour_id' => $request->tour_id,
            'montant' => $request->montant,
            'mode_paiement' => $request->mode_paiement,
            'date_paiement' => $request->date_paiement,
            'created_at' => now(),
            'created_by' => auth()->user()->id,
            'statut' => 'valide',
        ]);
        return redirect()->route('member.paiements.index')->with('success', 'Paiement effectué avec succès');
    }
}
