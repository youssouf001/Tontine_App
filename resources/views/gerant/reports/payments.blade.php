@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport des Paiements</h1>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Total des paiements -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Paiements</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPaiements }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paiements du mois -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Paiements du Mois</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paiementsMoisCourant }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row">
        <!-- Évolution des paiements -->
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution des Paiements</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="evolutionPaiements"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition par mode de paiement -->
        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Mode de Paiement</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="paiementsParMode"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des derniers paiements -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Derniers Paiements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Membre</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($derniersPaiements as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                            <td>{{ $paiement->membre->nom }}</td>
                            <td>{{ number_format($paiement->montant, 2) }} FCFA</td>
                            <td>{{ $paiement->mode_paiement }}</td>
                            <td>
                                <span class="badge badge-{{ $paiement->statut === 'payé' ? 'success' : 'warning' }}">
                                    {{ $paiement->statut }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Données pour les graphiques
const evolutionData = @json($evolutionPaiements);
const modeData = @json($paiementsParMode);

// Graphique d'évolution des paiements
const ctxEvolution = document.getElementById('evolutionPaiements').getContext('2d');
new Chart(ctxEvolution, {
    type: 'line',
    data: {
        labels: evolutionData.map(item => `${item.mois}/${item.annee}`),
        datasets: [{
            label: 'Nombre de Paiements',
            data: evolutionData.map(item => item.total),
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Graphique de répartition par mode
const ctxMode = document.getElementById('paiementsParMode').getContext('2d');
new Chart(ctxMode, {
    type: 'pie',
    data: {
        labels: modeData.map(item => item.mode_paiement),
        datasets: [{
            data: modeData.map(item => item.total),
            backgroundColor: [
                'rgba(78, 115, 223, 0.5)',
                'rgba(231, 74, 59, 0.5)',
                'rgba(246, 194, 62, 0.5)'
            ],
            borderColor: [
                'rgba(78, 115, 223, 1)',
                'rgba(231, 74, 59, 1)',
                'rgba(246, 194, 62, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
@endpush
@endsection 