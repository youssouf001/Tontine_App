<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Affiche la liste des tours du membre connecté
     */
    public function index()
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        $tours = Tour::whereHas('members', function($query) {
                $query->where('member_id', auth()->user()->member->id);
            })
            ->with(['manager', 'members'])
            ->latest()
            ->paginate(10);

        return view('member.tours.index', compact('tours'));
    }

    /**
     * Affiche les détails d'un tour spécifique
     */
    public function show(Tour $tour)
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        // Vérifier que le membre fait partie du tour
        if (!$tour->members->contains(auth()->user()->member->id)) {
            abort(403, 'Accès non autorisé.');
        }

        $tour->load(['manager', 'members']);

        return view('member.tours.show', compact('tour'));
    }
} 