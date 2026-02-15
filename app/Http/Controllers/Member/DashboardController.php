<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tour;
use App\Models\Paiement;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistiques
        $statistiques = [
            'total_tontines' => Tour::whereHas('participants', function($query) use ($user) {
                $query->where('users.id', $user->id);
            })->count(),
            
            'tours_actifs' => Tour::whereHas('participants', function($query) use ($user) {
                $query->where('users.id', $user->id);
            })->where('statut', 'en_cours')->count(),
            
            'tours_termines' => Tour::whereHas('participants', function($query) use ($user) {
                $query->where('users.id', $user->id);
            })->where('statut', 'termine')->count(),
            
            'paiements_effectues' => Paiement::where('membre_id', $user->id)->count(),
            
            'montant_total_paye' => Paiement::where('membre_id', $user->id)->sum('montant')
        ];
        
        // Tontines actives
        $tours_actifs = Tour::whereHas('participants', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->where('statut', 'en_cours')->latest()->take(5)->get();
        
        // Derniers paiements
        $derniers_paiements = Paiement::where('membre_id', $user->id)
            ->with('tour')
            ->latest()
            ->take(5)
            ->get();
        
        return view('member.dashboard', compact('statistiques', 'tours_actifs', 'derniers_paiements'));
    }
}
