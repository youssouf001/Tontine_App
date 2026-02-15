<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Paiement;
use App\Models\Tour;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord du gérant
     */
    public function index()
    {
        // Récupérer les IDs des tontines du gérant connecté
        $tontineIds = \App\Models\Tontine::where('gerant_id', auth()->id())->pluck('id');

        // Statistiques générales filtrées par gérant
        $totalMembers = Member::whereHas('tontines', function ($query) use ($tontineIds) {
            $query->whereIn('tontines.id', $tontineIds);
        })->count();

        $activeMembers = Member::where('is_active', true)
            ->whereHas('tontines', function ($query) use ($tontineIds) {
                $query->whereIn('tontines.id', $tontineIds);
            })->count();

        $totalTours = Tour::whereIn('tontine_id', $tontineIds)->count();
        $activeTours = Tour::whereIn('tontine_id', $tontineIds)
            ->where('date_fin', '>=', now())->count();

        // Statistiques financières filtrées par gérant
        $totalPaiements = Paiement::whereHas('tour', function ($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })->sum('montant');

        $paiementsMoisCourant = Paiement::whereHas('tour', function ($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })
        ->whereMonth('date_paiement', now()->month)
        ->whereYear('date_paiement', now()->year)
        ->sum('montant');

        // Répartition des paiements par mode (filtrée par gérant)
        $paiementsParMode = Paiement::whereHas('tour', function ($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })
        ->select('mode_paiement', DB::raw('SUM(montant) as montant_total'))
        ->groupBy('mode_paiement')
        ->get();

        // Évolution des paiements sur 6 mois (filtrée par gérant)
        $evolutionPaiements = Paiement::whereHas('tour', function ($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })
        ->select(
            DB::raw('YEAR(date_paiement) as annee'),
            DB::raw('MONTH(date_paiement) as mois'),
            DB::raw('SUM(montant) as total')
        )
        ->where('date_paiement', '>=', now()->subMonths(6))
        ->groupBy('annee', 'mois')
        ->orderBy('annee')
        ->orderBy('mois')
        ->get();

        // Derniers paiements (filtrés par gérant)
        $derniersPaiements = Paiement::whereHas('tour', function ($query) use ($tontineIds) {
            $query->whereIn('tontine_id', $tontineIds);
        })
        ->with('membre')
        ->latest('date_paiement')
        ->take(5)
        ->get();

        // Derniers membres (filtrés par gérant)
        $derniersMembres = Member::whereHas('tontines', function ($query) use ($tontineIds) {
            $query->whereIn('tontines.id', $tontineIds);
        })
        ->latest()
        ->take(5)
        ->get();

        // Tours en cours avec nombre de participants (filtrés par gérant)
        $toursEnCours = Tour::whereIn('tontine_id', $tontineIds)
            ->withCount('participants')
            ->where('date_fin', '>=', now())
            ->orderBy('date_debut')
            ->get();

        return view('gerant.dashboard.index', compact(
            'totalMembers',
            'activeMembers',
            'totalTours',
            'activeTours',
            'totalPaiements',
            'paiementsMoisCourant',
            'paiementsParMode',
            'evolutionPaiements',
            'derniersPaiements',
            'derniersMembres',
            'toursEnCours'
        ));
    }
}
