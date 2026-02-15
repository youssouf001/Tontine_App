<?php
// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contribution;
use App\Models\Paiement;
use App\Models\Member;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Affiche la page d'accueil des rapports
     */
    public function index()
    {
        // Statistiques générales
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $totalTours = Tour::count();
        $activeTours = Tour::where('status', 'active')->count();
        $totalContributions = Contribution::sum('amount');
        $totalPayments = Paiement::sum('montant');
        
        // Dernières activités
        $latestContributions = Contribution::with('member')
            ->latest()
            ->take(5)
            ->get();
            
        $latestPayments = Paiement::with(['membre', 'tour'])
            ->latest()
            ->take(5)
            ->get();
            
        $latestMembers = Member::latest()
            ->take(5)
            ->get();
            
        $latestTours = Tour::latest()
            ->take(5)
            ->get();
        
        return view('reports.index', compact(
            'totalMembers',
            'activeMembers',
            'totalTours',
            'activeTours',
            'totalContributions',
            'totalPayments',
            'latestContributions',
            'latestPayments',
            'latestMembers',
            'latestTours'
        ));
    }

    /**
     * Affiche le rapport des cotisations
     */
    public function contributions(Request $request)
    {
        $query = Contribution::with(['member', 'tour']);
        
        // Appliquer les filtres
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }
        
        if ($request->filled('statut')) {
            $query->where('status', $request->statut);
        }
        
        // Récupérer les statistiques
        $totalContributions = $query->sum('amount');
        $contributionsParStatut = Contribution::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();
        
        // Récupérer les cotisations paginées
        $contributions = $query->latest()->paginate(10);
        
        // Gérer l'export si demandé
        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                // Logique d'export PDF
                return $this->exportPdf($contributions, $totalContributions, $contributionsParStatut);
            } elseif ($request->export === 'excel') {
                // Logique d'export Excel
                return $this->exportExcel($contributions, $totalContributions, $contributionsParStatut);
            }
        }
        
        return view('reports.contributions', compact(
            'contributions',
            'totalContributions',
            'contributionsParStatut'
        ));
    }
    
    private function exportPdf($contributions, $totalContributions, $contributionsParStatut)
    {
        // TODO: Implémenter l'export PDF
        return response()->json(['message' => 'Export PDF à implémenter']);
    }
    
    private function exportExcel($contributions, $totalContributions, $contributionsParStatut)
    {
        // TODO: Implémenter l'export Excel
        return response()->json(['message' => 'Export Excel à implémenter']);
    }
    
    /**
     * Affiche le rapport des paiements
     */
    public function payments(Request $request)
    {
        $query = Paiement::query();

        $montantTotal = $query->sum('montant');
        $totalPaiements = Paiement::count();
        $paiementsEnAttente = Paiement::where('statut', 'en_attente')->count();
        $paiementsRejetes = Paiement::where('statut', 'rejete')->count();
        $paiementsValides = Paiement::where('statut', 'valide')->count();

        $paiements = $query->with(['membre', 'tour', 'createdBy'])
            ->orderBy('date_paiement', 'desc')
            ->paginate(10);

        return view('reports.paiements', compact(
            'paiements',
            'montantTotal',
            'totalPaiements',
            'paiementsEnAttente',
            'paiementsRejetes',
            'paiementsValides'
        ));
    }
    
    /**
     * Affiche le rapport des membres
     */
    public function members(Request $request)
    {
        $query = Member::query();
        
        // Filtres
        if ($request->has('statut')) {
            if ($request->statut === 'actif') {
                $query->where('is_active', true);
            } elseif ($request->statut === 'inactif') {
                $query->where('is_active', false);
            }
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Statistiques
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $inactiveMembers = Member::where('is_active', false)->count();
        
        // Calcul de la contribution moyenne
        $averageContributions = Contribution::avg('amount') ?? 0;
        
        // Pagination des membres
        $members = $query->latest()->paginate(10);
        
        // Export
        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                return $this->exportMembersPdf($members);
            } elseif ($request->export === 'excel') {
                return $this->exportMembersExcel($members);
            }
        }
        
        return view('reports.members', compact(
            'members',
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'averageContributions'
        ));
    }
    
    private function exportMembersPdf($membres)
    {
        // TODO: Implémenter l'export PDF
        return response()->json(['message' => 'Export PDF non implémenté']);
    }
    
    private function exportMembersExcel($membres)
    {
        // TODO: Implémenter l'export Excel
        return response()->json(['message' => 'Export Excel non implémenté']);
    }
    
    /**
     * Affiche le rapport financier
     */
    public function financial(Request $request)
    {
        // Période par défaut : année en cours
        $annee = $request->has('annee') ? $request->annee : date('Y');
        
        // Revenus (paiements)
        $revenus = Paiement::whereYear('date_paiement', $annee)
            ->sum('montant');
        
        // Dépenses (à adapter selon votre modèle)
        $depenses = 0; // À remplacer par votre logique de dépenses
        
        // Bénéfice
        $benefice = $revenus - $depenses;
        
        // Évolution mensuelle
        $evolutionMensuelle = Paiement::select(
                DB::raw('MONTH(date_paiement) as mois'),
                DB::raw('SUM(montant) as total')
            )
            ->whereYear('date_paiement', $annee)
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();
        
        // Répartition par mode de paiement
        $repartitionPaiements = Paiement::select(
                'mode_paiement',
                DB::raw('COUNT(*) as nombre'),
                DB::raw('SUM(montant) as montant_total')
            )
            ->whereYear('date_paiement', $annee)
            ->groupBy('mode_paiement')
            ->get();
        
        // Tours en cours et leurs montants
        $toursEnCours = Tour::where('statut', 'en_cours')
            ->get();
        
        return view('reports.financial', compact(
            'revenus', 
            'depenses', 
            'benefice', 
            'evolutionMensuelle', 
            'repartitionPaiements', 
            'toursEnCours',
            'annee'
        ));
    }
}