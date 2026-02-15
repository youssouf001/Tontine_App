<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /**
     * Affiche la liste des membres
     */
    public function index()
    {
        $members = Member::with(['paiements' => function($query) {
                $query->latest('date_paiement');
            }])
            ->latest()
            ->paginate(10);
        
        // Statistiques des membres
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $inactiveMembers = Member::where('is_active', false)->count();
        
        return view('gerant.members.index', compact(
            'members',
            'totalMembers',
            'activeMembers',
            'inactiveMembers'
        ));
    }
} 