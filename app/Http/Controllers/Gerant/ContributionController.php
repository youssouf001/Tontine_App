<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContributionController extends Controller
{
    /**
     * Affiche la liste des cotisations
     */
    public function index()
    {
        $contributions = Contribution::with(['membre', 'tour'])
            ->latest('date_contribution')
            ->paginate(10);
        
        // Statistiques des cotisations
        $totalContributions = Contribution::count();
        $pendingContributions = Contribution::where('statut', 'en attente')->count();
        $completedContributions = Contribution::where('statut', 'payé')->count();
        
        return view('gerant.contributions.index', compact(
            'contributions',
            'totalContributions',
            'pendingContributions',
            'completedContributions'
        ));
    }
} 