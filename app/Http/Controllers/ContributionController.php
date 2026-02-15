<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContributionController extends Controller
{
    /**
     * Display a listing of the contributions.
     */
    public function index(Request $request)
    {
        $query = Activity::with('member')
                        ->where('action', 'contribution');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $date = Carbon::createFromFormat('Y-m', $request->month);
            $query->whereYear('created_at', $date->year)
                  ->whereMonth('created_at', $date->month);
        }

        // Statistiques
        $totalContributions = $query->sum('amount');
        $monthlyContributions = Activity::where('action', 'contribution')
                                      ->whereMonth('created_at', now()->month)
                                      ->sum('amount');
        $pendingCount = Activity::where('action', 'contribution')
                               ->where('status', 'pending')
                               ->count();
        $totalMembers = Member::count();
        $activeContributors = Activity::where('action', 'contribution')
                                    ->where('status', 'completed')
                                    ->whereMonth('created_at', now()->month)
                                    ->distinct('member_id')
                                    ->count();
        $participationRate = $totalMembers > 0 ? round(($activeContributors / $totalMembers) * 100) : 0;

        // Récupérer les cotisations paginées
        $contributions = $query->latest()->paginate(10);

        return view('contributions.index', compact(
            'contributions',
            'totalContributions',
            'monthlyContributions',
            'pendingCount',
            'participationRate'
        ));
    }

    /**
     * Show the form for creating a new contribution.
     */
    public function create()
    {
        $members = Member::where('is_active', true)
                        ->orderBy('first_name')
                        ->get();

        return view('contributions.create', compact('members'));
    }

    /**
     * Store a newly created contribution in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'contribution_date' => 'required|date',
            'status' => 'required|in:completed,pending',
            'description' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $activity = Activity::create([
                'member_id' => $validated['member_id'],
                'action' => 'contribution',
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'description' => $validated['description'] ?? null,
                'created_at' => Carbon::parse($validated['contribution_date']),
            ]);

            // Si la cotisation est complétée, mettre à jour le solde du membre
            if ($validated['status'] === 'completed') {
                $member = Member::find($validated['member_id']);
                $member->increment('balance', $validated['amount']);
            }
        });

        return redirect()
            ->route('contributions.index')
            ->with('success', 'Cotisation enregistrée avec succès');
    }

    /**
     * Display the specified contribution.
     */
    public function show(Activity $contribution)
    {
        $contribution->load('member');
        return view('contributions.show', compact('contribution'));
    }

    /**
     * Show the form for editing the specified contribution.
     */
    public function edit(Activity $contribution)
    {
        $members = Member::where('is_active', true)
                        ->orderBy('first_name')
                        ->get();

        return view('contributions.edit', compact('contribution', 'members'));
    }

    /**
     * Update the specified contribution in storage.
     */
    public function update(Request $request, Activity $contribution)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'contribution_date' => 'required|date',
            'status' => 'required|in:completed,pending',
            'description' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($contribution, $validated) {
            // Si le statut change de complété à en attente, décrémenter le solde
            if ($contribution->status === 'completed' && $validated['status'] === 'pending') {
                $contribution->member->decrement('balance', $contribution->amount);
            }
            // Si le statut change de en attente à complété, incrémenter le solde
            elseif ($contribution->status === 'pending' && $validated['status'] === 'completed') {
                $contribution->member->increment('balance', $validated['amount']);
            }
            // Si le montant change et que le statut reste complété
            elseif ($contribution->status === 'completed' && $validated['status'] === 'completed' && $contribution->amount !== $validated['amount']) {
                $difference = $validated['amount'] - $contribution->amount;
                $contribution->member->increment('balance', $difference);
            }

            $contribution->update([
                'member_id' => $validated['member_id'],
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'description' => $validated['description'] ?? null,
                'created_at' => Carbon::parse($validated['contribution_date']),
            ]);
        });

        return redirect()
            ->route('contributions.index')
            ->with('success', 'Cotisation mise à jour avec succès');
    }

    /**
     * Remove the specified contribution from storage.
     */
    public function destroy(Activity $contribution)
    {
        if ($contribution->status === 'completed') {
            $contribution->member->decrement('balance', $contribution->amount);
        }

        $contribution->delete();

        return back()->with('success', 'Cotisation supprimée avec succès');
    }

    /**
     * Display a listing of pending contributions.
     */
    public function pending(Request $request)
    {
        $query = Activity::with('member')
                        ->where('action', 'contribution')
                        ->where('status', 'pending');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('month')) {
            $date = Carbon::createFromFormat('Y-m', $request->month);
            $query->whereYear('created_at', $date->year)
                  ->whereMonth('created_at', $date->month);
        }

        // Statistiques
        $pendingCount = $query->count();
        $pendingAmount = $query->sum('amount');
        $totalMembers = Member::count();
        $activeContributors = Activity::where('action', 'contribution')
                                    ->where('status', 'completed')
                                    ->whereMonth('created_at', now()->month)
                                    ->distinct('member_id')
                                    ->count();
        $participationRate = $totalMembers > 0 ? round(($activeContributors / $totalMembers) * 100) : 0;

        // Récupérer les cotisations en attente paginées
        $contributions = $query->latest()->paginate(10);

        return view('contributions.pending', compact(
            'contributions',
            'pendingCount',
            'pendingAmount',
            'participationRate'
        ));
    }

    /**
     * Mark a contribution as completed.
     */
    public function complete(Activity $contribution)
    {
        if ($contribution->status !== 'completed') {
            DB::transaction(function () use ($contribution) {
                $contribution->update(['status' => 'completed']);
                $contribution->member->increment('balance', $contribution->amount);
            });
        }

        return back()->with('success', 'Cotisation marquée comme complétée');
    }
}
