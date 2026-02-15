<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Manager;

class ManagerController extends Controller
{
    /**
     * Affiche la liste des gérants (users avec le rôle 'gerant').
     */
    public function index()
    {
        $managers = \App\Models\User::role('gerant')
            ->whereHas('roles', function($query) {
                $query->where('name', 'gerant');
            })
            ->whereDoesntHave('roles', function($query) {
                $query->where('name', 'admin');
            })
            ->with(['tontines.membres' => function($query) {
                $query->wherePivot('statut', 'valide');
            }])
            ->paginate(15);

        $managers->setCollection(
            $managers->getCollection()->map(function ($manager) {
                $manager->members_count = $manager->tontines->sum(function($tontine) {
                    return $tontine->membres->where('pivot.statut', 'valide')->count();
                });
                return $manager;
            })
        );

        return view('managers.index', compact('managers'));
    }
    public function performance(Manager $manager)
    {
        // Charger les relations nécessaires
        $manager->load(['tontines' => function ($query) {
            $query->withCount('members')
                  ->withSum('payments', 'amount')
                  ->latest()
                  ->take(5);
        }]);

        // Calculer les statistiques
        $manager->tontines_count = $manager->tontines()->count();
        $manager->members_count = $manager->tontines()->withCount('members')->get()->sum('members_count');
        $manager->total_payments = $manager->tontines()->withSum('payments', 'amount')->get()->sum('payments_sum_amount');
        $manager->overdue_payments_count = $manager->tontines()
            ->whereHas('payments', function ($query) {
                $query->where('due_date', '<', now())
                      ->where('status', '!=', 'paid');
            })
            ->count();

        // Données pour le graphique des paiements
        $paymentLabels = [];
        $paymentData = [];
        $payments = $manager->tontines()
            ->withSum('payments', 'amount')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(payments_sum_amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        foreach ($payments as $payment) {
            $date = \Carbon\Carbon::createFromDate($payment->year, $payment->month, 1);
            $paymentLabels[] = $date->format('M Y');
            $paymentData[] = $payment->total;
        }

        // Données pour le graphique des tontines
        $tontineLabels = ['En cours', 'Terminées', 'En attente', 'Annulées'];
        $tontineData = [
            $manager->tontines()->where('status', 'active')->count(),
            $manager->tontines()->where('status', 'completed')->count(),
            $manager->tontines()->where('status', 'pending')->count(),
            $manager->tontines()->where('status', 'cancelled')->count(),
        ];

        return view('admin.managers.performance', compact(
            'manager',
            'paymentLabels',
            'paymentData',
            'tontineLabels',
            'tontineData'
        ));
    }

    public function assign($manager)
    {
        $manager = User::findOrFail($manager);
        $roles = Role::all();
        $currentRoles = $manager->roles->pluck('id')->toArray();

        return view('admin.managers.assign', compact('manager', 'roles', 'currentRoles'));
    }

    public function assignRole(Request $request, $manager)
    {
        $manager = User::findOrFail($manager);

        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id'
        ]);

        $manager->roles()->sync($request->roles);

        return redirect()->route('admin.managers.index')
            ->with('success', 'Rôles assignés avec succès.');
    }
}
