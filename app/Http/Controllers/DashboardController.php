<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Member;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Paiement;
use App\Models\Tour;
use App\Models\Contribution;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        try {
            // Statistiques générales
            $totalMembers = Member::count();
            $activeMembers = Member::where('is_active', true)->count();
            $totalTours = Tour::count();
            $activeTours = Tour::where('statut', 'en_cours')->count();
            
            // Statistiques financières
            $totalPaiements = Paiement::sum('montant');
            $paiementsDuMois = Paiement::whereMonth('date_paiement', Carbon::now()->month)
                ->whereYear('date_paiement', Carbon::now()->year)
                ->sum('montant');
            
            // Paiements par mode
            $paiementsParMode = Paiement::select('mode_paiement', DB::raw('count(*) as total'), DB::raw('sum(montant) as montant_total'))
                ->groupBy('mode_paiement')
                ->get();
            
            // Évolution des paiements sur les 6 derniers mois
            $evolutionPaiements = Paiement::select(
                    DB::raw('MONTH(date_paiement) as mois'),
                    DB::raw('YEAR(date_paiement) as annee'),
                    DB::raw('SUM(montant) as total')
                )
                ->where('date_paiement', '>=', Carbon::now()->subMonths(6))
                ->groupBy('annee', 'mois')
                ->orderBy('annee')
                ->orderBy('mois')
                ->get();
            
            // Derniers paiements
            $derniersPaiements = Paiement::with(['membre', 'tour'])
                ->orderBy('date_paiement', 'desc')
                ->limit(5)
                ->get();
            
            // Derniers membres
            $derniersMembres = Member::orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            // Tours en cours
            $toursEnCours = Tour::where('statut', 'en_cours')
                ->withCount('participants')
                ->get();
            
            return view('dashboard.index', compact(
                'totalMembers',
                'activeMembers',
                'totalTours',
                'activeTours',
                'totalPaiements',
                'paiementsDuMois',
                'paiementsParMode',
                'evolutionPaiements',
                'derniersPaiements',
                'derniersMembres',
                'toursEnCours'
            ));
        } catch (\Exception $e) {
            return view('dashboard.index', [
                'totalMembers' => 0,
                'activeMembers' => 0,
                'totalTours' => 0,
                'activeTours' => 0,
                'totalPaiements' => 0,
                'paiementsDuMois' => 0,
                'paiementsParMode' => collect([]),
                'evolutionPaiements' => collect([]),
                'derniersPaiements' => collect([]),
                'derniersMembres' => collect([]),
                'toursEnCours' => collect([])
            ]);
        }
    }

    /**
     * Display the dashboard (alias for index method).
     */
    public function dashboard()
    {
        return $this->index();
    }

    /**
     * Get the total number of members.
     */
    private function getTotalMembers()
    {
        return Member::count();
    }

    /**
     * Calculate the growth rate of members for the current month.
     */
    private function calculateMembersGrowth()
    {
        $currentMonth = Member::whereMonth('created_at', now()->month)->count();
        $lastMonth = Member::whereMonth('created_at', now()->subMonth()->month)->count();

        if ($lastMonth == 0) {
            return $currentMonth > 0 ? 100 : 0;
        }

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100);
    }

    /**
     * Get the total contributions for the current month.
     */
    private function getMonthlyContributions()
    {
        try {
            return Activity::whereMonth('created_at', now()->month)
                          ->where('action', 'contribution')
                          ->where('status', 'completed')
                          ->sum('amount') ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Calculate the growth rate of contributions compared to last month.
     */
    private function calculateContributionsGrowth()
    {
        try {
            $currentMonth = $this->getMonthlyContributions();
            $lastMonth = Activity::whereMonth('created_at', now()->subMonth()->month)
                               ->where('action', 'contribution')
                               ->where('status', 'completed')
                               ->sum('amount') ?? 0;

            if ($lastMonth == 0) {
                return $currentMonth > 0 ? 100 : 0;
            }

            return round((($currentMonth - $lastMonth) / $lastMonth) * 100);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get the number of active members.
     */
    private function getActiveMembers()
    {
        return Member::where('is_active', true)->count();
    }

    /**
     * Get the number of new members this week.
     */
    private function getNewMembers()
    {
        return Member::where('created_at', '>=', now()->subWeek())->count();
    }

    /**
     * Get data for the contributions chart.
     */
    private function getContributionsChartData()
    {
        try {
            $data = [];
            $dates = [];
            
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dates[] = $date->format('d/m');
                
                $amount = Activity::whereDate('created_at', $date)
                                ->where('action', 'contribution')
                                ->where('status', 'completed')
                                ->sum('amount') ?? 0;
                
                $data[] = $amount;
            }
            
            return [
                'labels' => $dates,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }

    /**
     * Get archived members.
     */
    private function getArchivedMembers()
    {
        try {
            return Member::onlyTrashed()->paginate(10);
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    /**
     * Get archived members count.
     */
    private function getArchivedMembersCount()
    {
        try {
            return Member::onlyTrashed()->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get recently archived members count.
     */
    private function getRecentlyArchivedCount()
    {
        try {
            return Member::onlyTrashed()
                ->where('deleted_at', '>=', now()->subDays(30))
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get restorable members count.
     */
    private function getRestorableMembersCount()
    {
        try {
            return Member::onlyTrashed()
                ->where('deleted_at', '>=', now()->subDays(30))
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }
}