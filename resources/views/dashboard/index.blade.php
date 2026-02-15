@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord</h1>
        <a href="{{ route('reports.financial') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Rapport Financier
        </a>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Total des Membres -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Membres</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalMembers, 0, ',', ' ') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Membres Actifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Membres Actifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($activeMembers, 0, ',', ' ') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total des Tours -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total des Tours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalTours, 0, ',', ' ') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tours Actifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tours Actifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($activeTours, 0, ',', ' ') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques et tableaux -->
    <div class="row">
        <!-- Graphique des paiements -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution des Paiements</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                            aria-labelledby="dropdownMenuLink">
                            <div class="dropdown-header">Options:</div>
                            <a class="dropdown-item" href="#">Voir les détails</a>
                            <a class="dropdown-item" href="#">Exporter</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="paiementsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition des paiements -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des Paiements</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                            aria-labelledby="dropdownMenuLink">
                            <div class="dropdown-header">Options:</div>
                            <a class="dropdown-item" href="#">Voir les détails</a>
                            <a class="dropdown-item" href="#">Exporter</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="paiementsPieChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        @foreach($paiementsParMode as $mode)
                            <span class="mr-2">
                                <i class="fas fa-circle
                                    @if($mode->mode_paiement == 'especes') text-primary
                                    @elseif($mode->mode_paiement == 'virement') text-success
                                    @else text-info
                                    @endif"></i>
                                {{ ucfirst($mode->mode_paiement) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableaux de données -->
    <div class="row">
        <!-- Derniers paiements -->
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
                                    <th>Date</th>
                                    <th>Membre</th>
                                    <th>Montant</th>
                                    <th>Mode</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($derniersPaiements as $paiement)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                                    <td>{{ $paiement->membre->first_name }} {{ $paiement->membre->last_name }}</td>
                                    <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ ucfirst($paiement->mode_paiement) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucun paiement récent</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-primary">Voir tous les paiements</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Derniers membres -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Derniers Membres</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Téléphone</th>
                                    <th>Date d'inscription</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($derniersMembres as $membre)
                                <tr>
                                    <td>{{ $membre->first_name }} {{ $membre->last_name }}</td>
                                    <td>{{ $membre->phone }}</td>
                                    <td>{{ \Carbon\Carbon::parse($membre->created_at)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($membre->is_active)
                                            <span class="badge badge-success">Actif</span>
                                        @else
                                            <span class="badge badge-danger">Inactif</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucun membre récent</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ auth()->user()->hasRole('admin') ? route('admin.members.index') : route('gerant.members.index') }}" class="btn btn-sm btn-primary">Voir tous les membres</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tours en cours -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tours en Cours</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nom du Tour</th>
                                    <th>Date de début</th>
                                    <th>Date de fin</th>
                                    <th>Montant</th>
                                    <th>Participants</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($toursEnCours as $tour)
                                <tr>
                                    <td>{{ $tour->nom }}</td>
                                    <td>{{ \Carbon\Carbon::parse($tour->date_debut)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($tour->date_fin)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($tour->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ $tour->participants_count }}</td>
                                    <td>
                                        <a href="{{ route('tours.show', $tour->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucun tour en cours</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        @php
                            $route = auth()->user()->hasRole('admin') ? 'admin.tours.index' :
                                     (auth()->user()->hasRole('gerant') ? 'gerant.tours.index' : 'member.tours.index');
                        @endphp
                        <a href="{{ route($route) }}" class="btn btn-sm btn-primary">Voir tous les tours</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Données pour le graphique des paiements
    const paiementsData = @json($evolutionPaiements);

    // Préparation des données pour le graphique
    const labels = paiementsData.map(item => {
        const date = new Date(item.annee, item.mois - 1);
        return date.toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
    });

    const montants = paiementsData.map(item => item.total);

    // Graphique des paiements
    const paiementsChart = new Chart(document.getElementById('paiementsChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Montant des paiements (FCFA)',
                data: montants,
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                pointRadius: 3,
                pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointBorderColor: 'rgba(78, 115, 223, 1)',
                pointHoverRadius: 3,
                pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                pointHitRadius: 10,
                pointBorderWidth: 2,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: {
                    left: 10,
                    right: 25,
                    top: 25,
                    bottom: 0
                }
            },
            scales: {
                xAxes: [{
                    time: {
                        unit: 'date'
                    },
                    gridLines: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        maxTicksLimit: 7
                    }
                }],
                yAxes: [{
                    ticks: {
                        maxTicksLimit: 5,
                        padding: 10,
                        callback: function(value, index, values) {
                            return value.toLocaleString('fr-FR') + ' FCFA';
                        }
                    },
                    gridLines: {
                        color: "rgb(234, 236, 244)",
                        zeroLineColor: "rgb(234, 236, 244)",
                        drawBorder: false,
                        borderDash: [2],
                        zeroLineBorderDash: [2]
                    }
                }]
            },
            legend: {
                display: false
            },
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                titleMarginBottom: 10,
                titleFontColor: '#6e707e',
                titleFontSize: 14,
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                intersect: false,
                mode: 'index',
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, chart) {
                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                        return datasetLabel + ': ' + tooltipItem.yLabel.toLocaleString('fr-FR') + ' FCFA';
                    }
                }
            }
        }
    });

    // Données pour le graphique en camembert des paiements
    const paiementsParModeData = @json($paiementsParMode);

    // Préparation des données pour le graphique en camembert
    const pieLabels = paiementsParModeData.map(item => {
        if (item.mode_paiement === 'especes') return 'Espèces';
        if (item.mode_paiement === 'virement') return 'Virement';
        if (item.mode_paiement === 'cheque') return 'Chèque';
        return item.mode_paiement;
    });

    const pieMontants = paiementsParModeData.map(item => item.montant_total);

    // Graphique en camembert des paiements
    const paiementsPieChart = new Chart(document.getElementById('paiementsPieChart'), {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieMontants,
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }]
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, chart) {
                        var datasetLabel = chart.datasets[tooltipItem.datasetIndex].data[tooltipItem.index] || '';
                        return chart.labels[tooltipItem.index] + ': ' + datasetLabel.toLocaleString('fr-FR') + ' FCFA';
                    }
                }
            },
            legend: {
                display: false
            },
            cutoutPercentage: 80,
        }
    });
</script>
@endpush
