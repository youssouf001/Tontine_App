@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport Financier</h1>
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.financial') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="year" class="form-label">Année</label>
                    <select class="form-select" id="year" name="year">
                        @for($i = date('Y'); $i >= date('Y')-5; $i--)
                            <option value="{{ $i }}" {{ $i == $annee ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="month" class="form-label">Mois</label>
                    <select class="form-select" id="month" name="month">
                        <option value="">Tous les mois</option>
                        @foreach(['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'] as $key => $month)
                            <option value="{{ $key + 1 }}" {{ request('month') == $key + 1 ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Revenus -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Revenus Totaux</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($revenus, 0, ',', ' ') }} XOF</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dépenses -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Dépenses Totales</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($depenses, 0, ',', ' ') }} XOF</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bénéfice -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Bénéfice Net</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($benefice, 0, ',', ' ') }} XOF</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row">
        <!-- Évolution Mensuelle -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution Mensuelle</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="evolutionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition des Paiements -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des Paiements</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4">
                        <canvas id="repartitionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tours en Cours -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tours en Cours</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tour</th>
                            <th>Montant Total</th>
                            <th>Montant Collecté</th>
                            <th>Progression</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($toursEnCours as $tour)
                        <tr>
                            <td>{{ $tour->name }}</td>
                            <td>{{ number_format($tour->total_amount, 0, ',', ' ') }} XOF</td>
                            <td>{{ number_format($tour->collected_amount, 0, ',', ' ') }} XOF</td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ ($tour->collected_amount / $tour->total_amount) * 100 }}%"
                                         aria-valuenow="{{ ($tour->collected_amount / $tour->total_amount) * 100 }}" 
                                         aria-valuemin="0" aria-valuemax="100">
                                        {{ round(($tour->collected_amount / $tour->total_amount) * 100) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($tour->status == 'active')
                                    <span class="badge bg-success">Actif</span>
                                @elseif($tour->status == 'completed')
                                    <span class="badge bg-info">Terminé</span>
                                @else
                                    <span class="badge bg-warning">En attente</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-3">
                <a href="{{ auth()->user()->hasRole('admin') ? route('admin.members.index') : route('gerant.members.index') }}" class="btn btn-sm btn-primary">Voir tous les membres</a>
            </div>
        </div>
    </div>
</div>
<div class="text-center mt-3">
    <a href="{{ auth()->user()->hasRole('admin') ? route('admin.members.index') : route('gerant.members.index') }}" class="btn btn-sm btn-primary">Voir tous les membres</a>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Données pour le graphique d'évolution mensuelle
const evolutionData = {
    labels: {!! json_encode($evolutionMensuelle->pluck('month')) !!},
    datasets: [{
        label: 'Revenus',
        data: {!! json_encode($evolutionMensuelle->pluck('revenue')) !!},
        borderColor: 'rgb(40, 167, 69)',
        backgroundColor: 'rgba(40, 167, 69, 0.1)',
        fill: true
    }, {
        label: 'Dépenses',
        data: {!! json_encode($evolutionMensuelle->pluck('expense')) !!},
        borderColor: 'rgb(220, 53, 69)',
        backgroundColor: 'rgba(220, 53, 69, 0.1)',
        fill: true
    }]
};

// Données pour le graphique de répartition
const repartitionData = {
    labels: {!! json_encode($repartitionPaiements->pluck('method')) !!},
    datasets: [{
        data: {!! json_encode($repartitionPaiements->pluck('amount')) !!},
        backgroundColor: [
            'rgba(40, 167, 69, 0.8)',
            'rgba(0, 123, 255, 0.8)',
            'rgba(255, 193, 7, 0.8)',
            'rgba(220, 53, 69, 0.8)'
        ]
    }]
};

// Configuration des graphiques
document.addEventListener('DOMContentLoaded', function() {
    // Graphique d'évolution
    new Chart(document.getElementById('evolutionChart'), {
        type: 'line',
        data: evolutionData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' XOF';
                        }
                    }
                }
            }
        }
    });

    // Graphique de répartition
    new Chart(document.getElementById('repartitionChart'), {
        type: 'pie',
        data: repartitionData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush 