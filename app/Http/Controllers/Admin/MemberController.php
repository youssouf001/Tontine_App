    public function show(Member $member)
    {
        return view('admin.members.show', compact('member'));
    }
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:members'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $member = Member::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Membre créé avec succès.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:members,email,' . $member->id],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $member->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ]);

        if ($request->filled('password')) {
            $member->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('admin.members.index')
            ->with('success', 'Membre mis à jour avec succès.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Membre supprimé avec succès.');
    }

    public function performance(Member $member)
    {
        // Charger les relations nécessaires
        $member->load(['payments' => function ($query) {
            $query->latest()->take(5);
        }, 'contributions' => function ($query) {
            $query->latest()->take(5);
        }]);

        // Calculer les statistiques
        $member->total_payments = $member->payments()->sum('amount');
        $member->total_contributions = $member->contributions()->sum('amount');
        $member->overdue_payments = $member->payments()
            ->where('due_date', '<', now())
            ->where('status', '!=', 'paid')
            ->count();

        // Données pour le graphique des paiements
        $paymentLabels = [];
        $paymentData = [];
        $payments = $member->payments()
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        foreach ($payments as $payment) {
            $date = \Carbon\Carbon::createFromDate($payment->year, $payment->month, 1);
            $paymentLabels[] = $date->format('M Y');
            $paymentData[] = $payment->total;
        }

        // Données pour le graphique des cotisations
        $contributionLabels = [];
        $contributionData = [];
        $contributions = $member->contributions()
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        foreach ($contributions as $contribution) {
            $date = \Carbon\Carbon::createFromDate($contribution->year, $contribution->month, 1);
            $contributionLabels[] = $date->format('M Y');
            $contributionData[] = $contribution->total;
        }

        return view('admin.members.performance', compact(
            'member',
            'paymentLabels',
            'paymentData',
            'contributionLabels',
            'contributionData'
        ));
    }

    public function stats()
    {
        // Statistiques générales
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $inactiveMembers = Member::where('status', 'inactive')->count();
        $archivedMembers = Member::onlyTrashed()->count();

        // Statistiques des paiements
        $totalPayments = Payment::whereHas('member')->sum('amount');
        $averagePayment = Payment::whereHas('member')->avg('amount');
        $overduePayments = Payment::whereHas('member')
            ->where('due_date', '<', now())
            ->where('status', '!=', 'paid')
            ->count();

        // Statistiques des cotisations
        $totalContributions = Contribution::whereHas('member')->sum('amount');
        $averageContribution = Contribution::whereHas('member')->avg('amount');

        // Évolution des membres sur les 6 derniers mois
        $memberEvolution = Member::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Distribution des membres par statut
        $memberStatus = Member::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        // Préparation des données pour les graphiques
        $evolutionLabels = $memberEvolution->pluck('month');
        $evolutionData = $memberEvolution->pluck('count');
        $statusLabels = $memberStatus->pluck('status');
        $statusData = $memberStatus->pluck('count');

        return view('admin.members.stats', compact(
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'archivedMembers',
            'totalPayments',
            'averagePayment',
            'overduePayments',
            'totalContributions',
            'averageContribution',
            'evolutionLabels',
            'evolutionData',
            'statusLabels',
            'statusData'
        ));
    }
}
