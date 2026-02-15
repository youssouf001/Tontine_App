<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Tour;
use App\Models\Member;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Affiche le rapport financier
     */
    public function financial()
    {
        // Statistiques financières générales
        $totalPaiements = Paiement::sum('montant');
        $paiementsMoisCourant = Paiement::whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->sum('montant');
        
        // Répartition des paiements par mode
        $paiementsParMode = Paiement::select('mode_paiement', DB::raw('SUM(montant) as montant_total'))
            ->groupBy('mode_paiement')
            ->get();
        
        // Évolution des paiements sur 12 mois
        $evolutionPaiements = Paiement::select(
                DB::raw('YEAR(date_paiement) as annee'),
                DB::raw('MONTH(date_paiement) as mois'),
                DB::raw('SUM(montant) as total')
            )
            ->where('date_paiement', '>=', now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        
        // Derniers paiements
        $derniersPaiements = Paiement::with('membre')
            ->latest('date_paiement')
            ->take(10)
            ->get();
        
        // Paiements en retard
        $paiementsEnRetard = Paiement::where('date_echeance', '<', now())
            ->where('statut', '!=', 'payé')
            ->with('membre')
            ->get();
        
        return view('gerant.reports.financial', compact(
            'totalPaiements',
            'paiementsMoisCourant',
            'paiementsParMode',
            'evolutionPaiements',
            'derniersPaiements',
            'paiementsEnRetard'
        ));
    }

    /**
     * Affiche le rapport des membres
     */
    public function members()
    {
        // Statistiques des membres
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $inactiveMembers = Member::where('is_active', false)->count();
        
        // Répartition par âge
        $repartitionAge = Member::select(
                DB::raw('FLOOR(DATEDIFF(CURRENT_DATE, date_naissance) / 365) as age'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('age')
            ->orderBy('age')
            ->get();
        
        // Répartition par genre
        $repartitionGenre = Member::select('genre', DB::raw('COUNT(*) as total'))
            ->groupBy('genre')
            ->get();
        
        // Derniers membres
        $derniersMembres = Member::latest()
            ->take(10)
            ->get();
        
        // Membres avec paiements en retard
        $membresEnRetard = Member::whereHas('paiements', function($query) {
                $query->where('date_echeance', '<', now())
                    ->where('statut', '!=', 'payé');
            })
            ->with(['paiements' => function($query) {
                $query->where('date_echeance', '<', now())
                    ->where('statut', '!=', 'payé');
            }])
            ->get();
        
        return view('gerant.reports.members', compact(
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'repartitionAge',
            'repartitionGenre',
            'derniersMembres',
            'membresEnRetard'
        ));
    }

    /**
     * Affiche le rapport des paiements
     */
    public function payments()
    {
        // Statistiques des paiements
        $totalPaiements = Paiement::count();
        $paiementsMoisCourant = Paiement::whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->count();
        
        // Répartition par mode de paiement
        $paiementsParMode = Paiement::select('mode_paiement', DB::raw('COUNT(*) as total'))
            ->groupBy('mode_paiement')
            ->get();
        
        // Évolution des paiements sur 12 mois
        $evolutionPaiements = Paiement::select(
                DB::raw('YEAR(date_paiement) as annee'),
                DB::raw('MONTH(date_paiement) as mois'),
                DB::raw('COUNT(*) as total')
            )
            ->where('date_paiement', '>=', now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        
        // Derniers paiements
        $derniersPaiements = Paiement::with('membre')
            ->latest('date_paiement')
            ->take(10)
            ->get();
        
        return view('gerant.reports.payments', compact(
            'totalPaiements',
            'paiementsMoisCourant',
            'paiementsParMode',
            'evolutionPaiements',
            'derniersPaiements'
        ));
    }

    /**
     * Affiche le rapport des cotisations
     */
    public function contributions()
    {
        // Statistiques des cotisations
        $totalContributions = Contribution::count();
        $contributionsMoisCourant = Contribution::whereMonth('date_contribution', now()->month)
            ->whereYear('date_contribution', now()->year)
            ->count();
        
        // Répartition par tour
        $contributionsParTour = Contribution::select('tour_id', DB::raw('COUNT(*) as total'))
            ->with('tour')
            ->groupBy('tour_id')
            ->get();
        
        // Évolution des cotisations sur 12 mois
        $evolutionContributions = Contribution::select(
                DB::raw('YEAR(date_contribution) as annee'),
                DB::raw('MONTH(date_contribution) as mois'),
                DB::raw('COUNT(*) as total')
            )
            ->where('date_contribution', '>=', now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        
        // Dernières cotisations
        $dernieresContributions = Contribution::with(['membre', 'tour'])
            ->latest('date_contribution')
            ->take(10)
            ->get();
        
        return view('gerant.reports.contributions', compact(
            'totalContributions',
            'contributionsMoisCourant',
            'contributionsParTour',
            'evolutionContributions',
            'dernieresContributions'
        ));
    }
} 