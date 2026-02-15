@extends('templates.template2.layouts.app')

@section('title', 'Historique des Transactions')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Historique des Transactions</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Rapports</a></li>
                        <li class="breadcrumb-item active">Transactions</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Liste des Transactions</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Membre</th>
                                    <th>Tontine</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($transaction instanceof \App\Models\Payment)
                                                <span class="badge badge-info">Paiement</span>
                                            @else
                                                <span class="badge badge-success">Cotisation</span>
                                            @endif
                                        </td>
                                        <td>{{ $transaction->member->name }}</td>
                                        <td>{{ $transaction->tontine->name }}</td>
                                        <td>{{ number_format($transaction->amount, 2) }} FCFA</td>
                                        <td>
                                            @if($transaction instanceof \App\Models\Payment)
                                                @if($transaction->status === 'paid')
                                                    <span class="badge badge-success">Payé</span>
                                                @elseif($transaction->status === 'pending')
                                                    <span class="badge badge-warning">En attente</span>
                                                @else
                                                    <span class="badge badge-danger">Refusé</span>
                                                @endif
                                            @else
                                                <span class="badge badge-success">Validé</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Aucune transaction trouvée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection 