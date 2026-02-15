<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Contribution;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function contributions()
    {
        $contributions = Contribution::with(['member', 'tontine'])
            ->latest()
            ->paginate(10);

        return view('admin.reports.contributions', compact('contributions'));
    }

    public function payments()
    {
        $payments = Payment::with(['member', 'tontine'])
            ->latest()
            ->paginate(10);

        return view('admin.reports.payments', compact('payments'));
    }

    public function members()
    {
        $members = Member::withCount(['payments', 'contributions'])
            ->withSum('payments', 'amount')
            ->withSum('contributions', 'amount')
            ->latest()
            ->paginate(10);

        return view('admin.reports.members', compact('members'));
    }

    public function financial()
    {
        // Statistiques financières globales
        $totalPayments = Payment::sum('amount');
        $totalContributions = Contribution::sum('amount');
        $overduePayments = Payment::where('due_date', '<', now())
            ->where('status', '!=', 'paid')
            ->count();

        // Évolution des paiements sur les 6 derniers mois
        $paymentLabels = [];
        $paymentData = [];
        $payments = Payment::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(amount) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        foreach ($payments as $payment) {
            $date = \Carbon\Carbon::createFromDate($payment->year, $payment->month, 1);
            $paymentLabels[] = $date->format('M Y');
            $paymentData[] = $payment->total;
        }

        // Évolution des cotisations sur les 6 derniers mois
        $contributionLabels = [];
        $contributionData = [];
        $contributions = Contribution::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(amount) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        foreach ($contributions as $contribution) {
            $date = \Carbon\Carbon::createFromDate($contribution->year, $contribution->month, 1);
            $contributionLabels[] = $date->format('M Y');
            $contributionData[] = $contribution->total;
        }

        return view('admin.reports.financial', compact(
            'totalPayments',
            'totalContributions',
            'overduePayments',
            'paymentLabels',
            'paymentData',
            'contributionLabels',
            'contributionData'
        ));
    }

    public function loans()
    {
        // Statistiques des prêts
        $totalLoans = Loan::sum('amount');
        $activeLoans = Loan::where('status', 'active')->count();
        $overdueLoans = Loan::where('status', 'overdue')->count();
        $completedLoans = Loan::where('status', 'completed')->count();

        // Liste des prêts avec pagination
        $loans = Loan::with(['member', 'tontine'])
            ->latest()
            ->paginate(15);

        // Évolution des prêts sur les 6 derniers mois
        $loanTrends = Loan::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count, SUM(amount) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $date = \Carbon\Carbon::createFromDate($item->year, $item->month, 1);
                return [
                    'month' => $date->format('M Y'),
                    'count' => $item->count,
                    'total' => $item->total
                ];
            });

        return view('admin.reports.loans', compact(
            'totalLoans',
            'activeLoans',
            'overdueLoans',
            'completedLoans',
            'loans',
            'loanTrends'
        ));
    }
}
