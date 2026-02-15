@extends('layouts.app')

@section('title', 'Statistiques des Gérants')

@section('content')
<div class="container-fluid">
    <!-- En-tête de la page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Statistiques des Gérants</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fa fa-print"></i> Imprimer
            </button>
            <button class="btn btn-success" onclick="exportToExcel()">
                <i class="fa fa-file-excel"></i> Exporter
            </button>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row mb-4">
        <!-- Total des gérants -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Gérants</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_managers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gérants actifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Gérants Actifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_managers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total des membres -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total des Membres</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_members'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total des cotisations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total des Cotisations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_contributions'], 0, ',', ' ') }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row">
        <!-- Performance des gérants -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Performance des Gérants</h6>
                    <div class="dropdown">
                        <button class="btn btn-link" type="button" id="dropdownMenuButton" data-toggle="dropdown">
                            <i class="fa fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" onclick="updateChart('week')">Cette semaine</a>
                            <a class="dropdown-item" href="#" onclick="updateChart('month')">Ce mois</a>
                            <a class="dropdown-item" href="#" onclick="updateChart('year')">Cette année</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition des membres -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des Membres par Gérant</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="membersDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau de performance détaillé -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Performance Détaillée par Gérant</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="performanceTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Gérant</th>
                            <th>Statut</th>
                            <th>Nombre de Membres</th>
                            <th>Total des Cotisations</th>
                            <th>Performance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['managers_performance'] as $manager)
                        <tr>
                            <td>{{ $manager['name'] }}</td>
                            <td>
                                @if($manager['is_active'])
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </td>
                            <td>{{ $manager['members_count'] }}</td>
                            <td>{{ number_format($manager['total_contributions'], 0, ',', ' ') }} FCFA</td>
                            <td>
                                @php
                                    $performance = $manager['members_count'] > 0 ? 
                                        ($manager['total_contributions'] / $manager['members_count']) : 0;
                                @endphp
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ min($performance / 100, 100) }}%"
                                         aria-valuenow="{{ $performance }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        {{ number_format($performance, 0, ',', ' ') }} FCFA/membre
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('managers.performance', $manager['id']) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fa fa-chart-line"></i> Détails
                                </a>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données pour le graphique de performance
    const performanceData = {
        labels: {!! json_encode($stats['managers_performance']->pluck('name')) !!},
        datasets: [{
            label: 'Nombre de Membres',
            data: {!! json_encode($stats['managers_performance']->pluck('members_count')) !!},
            backgroundColor: 'rgba(78, 115, 223, 0.05)',
            borderColor: 'rgba(78, 115, 223, 1)',
            pointBackgroundColor: 'rgba(78, 115, 223, 1)',
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: 'rgba(78, 115, 223, 1)'
        }]
    };

    // Configuration du graphique de performance
    const performanceConfig = {
        type: 'line',
        data: performanceData,
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };

    // Création du graphique de performance
    const performanceChart = new Chart(
        document.getElementById('performanceChart'),
        performanceConfig
    );

    // Données pour le graphique de répartition
    const distributionData = {
        labels: {!! json_encode($stats['managers_performance']->pluck('name')) !!},
        datasets: [{
            data: {!! json_encode($stats['managers_performance']->pluck('members_count')) !!},
            backgroundColor: [
                'rgba(78, 115, 223, 0.8)',
                'rgba(28, 200, 138, 0.8)',
                'rgba(246, 194, 62, 0.8)',
                'rgba(231, 74, 59, 0.8)',
                'rgba(54, 185, 204, 0.8)'
            ]
        }]
    };

    // Configuration du graphique de répartition
    const distributionConfig = {
        type: 'doughnut',
        data: distributionData,
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    };

    // Création du graphique de répartition
    const distributionChart = new Chart(
        document.getElementById('membersDistributionChart'),
        distributionConfig
    );
});

// Fonction pour mettre à jour le graphique
function updateChart(period) {
    // Implémenter la logique de mise à jour du graphique selon la période
    console.log('Mise à jour du graphique pour la période:', period);
}

// Fonction pour exporter les données en Excel
function exportToExcel() {
    // Implémenter l'exportation en Excel
    console.log('Exportation des données en Excel');
}
</script>
@endpush

@push('styles')
<style>
.chart-area {
    position: relative;
    height: 300px;
    width: 100%;
}

.chart-pie {
    position: relative;
    height: 300px;
    width: 100%;
}

.progress {
    height: 20px;
    background-color: #eaecf4;
}

.progress-bar {
    background-color: #4e73df;
    color: white;
    font-size: 12px;
    line-height: 20px;
    text-align: center;
}

.table th {
    background-color: #f8f9fc;
}

.badge {
    padding: 0.5em 0.75em;
}
</style>
@endpush
@endsection 