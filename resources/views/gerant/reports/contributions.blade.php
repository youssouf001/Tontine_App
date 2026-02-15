@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport des Cotisations</h1>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Total des cotisations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Cotisations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalContributions }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cotisations du mois -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Cotisations du Mois</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contributionsMoisCourant }}</div>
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
        <!-- Évolution des cotisations -->
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution des Cotisations</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="evolutionContributions"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition par tour -->
        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Tour</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="contributionsParTour"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des dernières cotisations -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Dernières Cotisations</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Membre</th>
                            <th>Tour</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dernieresContributions as $contribution)
                        <tr>
                            <td>{{ $contribution->date_contribution->format('d/m/Y') }}</td>
                            <td>{{ $contribution->membre->nom }}</td>
                            <td>{{ $contribution->tour->nom }}</td>
                            <td>{{ number_format($contribution->montant, 2) }} FCFA</td>
                            <td>
                                <span class="badge badge-{{ $contribution->statut === 'payé' ? 'success' : 'warning' }}">
                                    {{ $contribution->statut }}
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
const evolutionData = @json($evolutionContributions);
const tourData = @json($contributionsParTour);

// Graphique d'évolution des cotisations
const ctxEvolution = document.getElementById('evolutionContributions').getContext('2d');
new Chart(ctxEvolution, {
    type: 'line',
    data: {
        labels: evolutionData.map(item => `${item.mois}/${item.annee}`),
        datasets: [{
            label: 'Nombre de Cotisations',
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

// Graphique de répartition par tour
const ctxTour = document.getElementById('contributionsParTour').getContext('2d');
new Chart(ctxTour, {
    type: 'pie',
    data: {
        labels: tourData.map(item => item.tour.nom),
        datasets: [{
            data: tourData.map(item => item.total),
            backgroundColor: [
                'rgba(78, 115, 223, 0.5)',
                'rgba(231, 74, 59, 0.5)',
                'rgba(246, 194, 62, 0.5)',
                'rgba(28, 200, 138, 0.5)'
            ],
            borderColor: [
                'rgba(78, 115, 223, 1)',
                'rgba(231, 74, 59, 1)',
                'rgba(246, 194, 62, 1)',
                'rgba(28, 200, 138, 1)'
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