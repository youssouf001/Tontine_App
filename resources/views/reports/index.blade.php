@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapports</h1>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Membres -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Membres</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMembers }}</div>
                            <div class="small text-muted">{{ $activeMembers }} actifs</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tours -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTours }}</div>
                            <div class="small text-muted">{{ $activeTours }} actifs</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cotisations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Cotisations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalContributions, 0, ',', ' ') }} XOF</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paiements -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Paiements</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalPayments, 0, ',', ' ') }} XOF</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Types de rapports -->
    <div class="row">
        <!-- Rapport Financier -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rapport Financier</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">Analysez les revenus, dépenses et bénéfices de votre tontine.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('reports.financial') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-chart-line"></i> Voir le rapport
                    </a>
                </div>
            </div>
        </div>

        <!-- Rapport des Membres -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rapport des Membres</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">Consultez les statistiques et l'activité des membres.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('reports.members') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-users"></i> Voir le rapport
                    </a>
                </div>
            </div>
        </div>

        <!-- Rapport des Paiements -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rapport des Paiements</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">Analysez les paiements et leur répartition.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('reports.payments') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-money-bill"></i> Voir le rapport
                    </a>
                </div>
            </div>
        </div>

        <!-- Rapport des Cotisations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rapport des Cotisations</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">Suivez les cotisations et leur évolution.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('reports.contributions') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-hand-holding-usd"></i> Voir le rapport
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières activités -->
    <div class="row">
        <!-- Dernières Cotisations -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dernières Cotisations</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Membre</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestContributions as $contribution)
                                <tr>
                                    <td>{{ $contribution->member->name }}</td>
                                    <td>{{ number_format($contribution->amount, 0, ',', ' ') }} XOF</td>
                                    <td>{{ $contribution->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @if($contribution->status == 'completed')
                                            <span class="badge bg-success">Complété</span>
                                        @elseif($contribution->status == 'pending')
                                            <span class="badge bg-warning">En attente</span>
                                        @else
                                            <span class="badge bg-danger">Échoué</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Derniers Paiements -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Derniers Paiements</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Membre</th>
                                    <th>Tour</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestPayments as $payment)
                                <tr>
                                    <td>{{ $payment->membre->name }}</td>
                                    <td>{{ $payment->tour->name }}</td>
                                    <td>{{ number_format($payment->montant, 0, ',', ' ') }} XOF</td>
                                    <td>{{ $payment->date_paiement->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 