<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Contribution;
use Illuminate\Http\Request;

class ContributionController extends Controller
{
    /**
     * Affiche la liste des cotisations du membre connecté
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

        $contributions = Contribution::where('member_id', $user->member->id)
            ->with(['member'])
            ->latest()
            ->paginate(10);

        return view('member.contributions.index', compact('contributions'));
    }

    /**
     * Affiche les détails d'une cotisation spécifique
     */
    public function show(Contribution $contribution)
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

        // Vérifier que la cotisation appartient bien au membre connecté
        if ($contribution->member_id !== $user->member->id) {
            abort(403, 'Accès non autorisé.');
        }

        $contribution->load(['member']);

        return view('member.contributions.show', compact('contribution'));
    }
} 