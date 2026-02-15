<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Paiement;
use App\Models\Tour;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord administrateur
     */
    public function index()
    {
        // Statistiques générales
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $totalTours = Tour::count();
        $activeTours = Tour::where('date_fin', '>=', now())->count();
        $totalManagers = User::role('gerant')->count();
        
        // Statistiques financières
        $totalPaiements = Paiement::sum('montant');
        $paiementsMoisCourant = Paiement::whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->sum('montant');
        
        // Répartition des paiements par mode
        $paiementsParMode = Paiement::select('mode_paiement', DB::raw('SUM(montant) as montant_total'))
            ->groupBy('mode_paiement')
            ->get();
        
        // Évolution des paiements sur 6 mois
        $evolutionPaiements = Paiement::select(
                DB::raw('YEAR(date_paiement) as annee'),
                DB::raw('MONTH(date_paiement) as mois'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_paiement', '>=', now()->subMonths(6))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        
        // Derniers paiements
        $derniersPaiements = Paiement::with('membre')
            ->latest('date_paiement')
            ->take(5)
            ->get();
        
        // Derniers membres
        $derniersMembres = Member::latest()
            ->take(5)
            ->get();
        
        // Tours en cours avec nombre de participants
        $toursEnCours = Tour::withCount('participants')
            ->where('date_fin', '>=', now())
            ->orderBy('date_debut')
            ->get();

        // Liste des gérants
        $gerants = User::role('gerant')
            ->withCount(['tours', 'paiements'])
            ->get();
        
        return view('admin.dashboard.index', compact(
            'totalMembers',
            'activeMembers',
            'totalTours',
            'activeTours',
            'totalManagers',
            'totalPaiements',
            'paiementsMoisCourant',
            'paiementsParMode',
            'evolutionPaiements',
            'derniersPaiements',
            'derniersMembres',
            'toursEnCours',
            'gerants'
        ));
    }
} 