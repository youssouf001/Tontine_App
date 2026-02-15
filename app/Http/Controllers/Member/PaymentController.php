<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Affiche la liste des paiements du membre connecté
     */
    public function index()
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        $payments = Payment::where('member_id', auth()->user()->member->id)
            ->with(['tour', 'member'])
            ->latest()
            ->paginate(10);

        return view('member.payments.index', compact('payments'));
    }

    /**
     * Affiche les détails d'un paiement spécifique
     */
    public function show(Payment $payment)
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        // Vérifier que le paiement appartient bien au membre connecté
        if ($payment->member_id !== auth()->user()->member->id) {
            abort(403, 'Accès non autorisé.');
        }

        $payment->load(['tour', 'member']);

        return view('member.payments.show', compact('payment'));
    }
} 