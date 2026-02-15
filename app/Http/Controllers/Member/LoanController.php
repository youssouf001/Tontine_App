<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Affiche la liste des prêts du membre connecté
     */
    public function index()
    {
        $user = auth()->user();
        
        // Si l'utilisateur n'a pas de membre associé, essayer de relier un membre existant ou en créer un
        if (!$user->member) {
            $existing = \App\Models\Member::where('phone', $user->phone)
                ->orWhere('email', $user->email)
                ->first();
            if ($existing) {
                $existing->user_id = $user->id;
                $existing->save();
            } else {
                $user->createMember([
                    'first_name' => explode(' ', $user->name)[0] ?? $user->name,
                    'last_name' => explode(' ', $user->name)[1] ?? '',
                    'phone' => $user->phone ?? '',
                    'email' => $user->email,
                    'address' => $user->address ?? '',
                ]);
            }
            $user->refresh();
        }

        $loans = Loan::where('membre_id', $user->member->id)
            ->with(['tour'])
            ->latest()
            ->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    /**
     * Affiche les détails d'un prêt spécifique
     */
    public function show(Loan $loan)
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

        // Vérifier que le prêt appartient bien au membre connecté
        if ($loan->membre_id !== $user->member->id) {
            abort(403, 'Accès non autorisé.');
        }

        $loan->load(['tour']);

        return view('member.loans.show', compact('loan'));
    }

    /**
     * Affiche le formulaire de demande de prêt
     */
    public function create()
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

        $tours = Tour::where('statut', 'en_cours')
            ->whereDoesntHave('loans', function($query) use ($user) {
                $query->where('membre_id', $user->member->id);
            })
            ->get();

        return view('member.loans.create', compact('tours'));
    }

    /**
     * Enregistre une nouvelle demande de prêt
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:0',
            'raison' => 'required|string|max:255',
            'date_remboursement' => 'required|date|after:today',
        ]);

        $loan = new Loan();
        $loan->tour_id = $request->tour_id;
        $loan->membre_id = $user->member->id;
        $loan->montant = $request->montant;
        $loan->raison = $request->raison;
        $loan->date_remboursement = $request->date_remboursement;
        $loan->statut = 'en_attente';
        $loan->save();

        return redirect()->route('member.loans.index')
            ->with('success', 'Votre demande de prêt a été enregistrée avec succès.');
    }
} 