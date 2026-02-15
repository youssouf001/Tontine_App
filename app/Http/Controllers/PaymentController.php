<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controller;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $payments = Payment::with(['member', 'tour'])
            ->latest()
            ->paginate(10);

        return view('admin.paiements.index', compact('payments'));
    }

    public function create()
    {
        $members = Member::all();
        $tours = Tour::all();
        return view('admin.paiements.create', compact('members', 'tours'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'tour_id' => 'required|exists:tours,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'status' => 'required|in:pending,completed,failed',
            'description' => 'nullable|string',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Paiement créé avec succès.');
    }

    public function show(Payment $payment)
    {
        return view('admin.paiements.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $members = Member::all();
        $tours = Tour::all();
        return view('admin.paiements.edit', compact('payment', 'members', 'tours'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'tour_id' => 'required|exists:tours,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'status' => 'required|in:pending,completed,failed',
            'description' => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Paiement mis à jour avec succès.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }

    public function overdue()
    {
        $overduePayments = Payment::with(['member', 'tour'])
            ->overdue()
            ->latest()
            ->paginate(10);

        return view('admin.paiements.overdue', compact('overduePayments'));
    }
} 