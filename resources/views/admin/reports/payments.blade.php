@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport des Paiements</h1>
    </div>

    <!-- Statistiques -->
    <div class="row">
        <!-- Total des Paiements -->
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
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paiements du Mois -->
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
        <!-- Paiements par Mois -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution des Paiements</h6>
                </div>
                <div class="card-body">
                    <canvas id="paiementsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Paiements par Mode -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Paiements par Mode</h6>
                </div>
                <div class="card-body">
                    <canvas id="modeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des Paiements -->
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
                            <th>Tour</th>
                            <th>Gérant</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($derniersPaiements as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                            <td>{{ $paiement->member->name }}</td>
                            <td>{{ $paiement->tour->titre }}</td>
                            <td>{{ $paiement->gerant->name }}</td>
                            <td>{{ number_format($paiement->montant, 0, ',', ' ') }} XOF</td>
                            <td>{{ $paiement->mode_paiement }}</td>
                            <td>
                                @if($paiement->statut == 'valide')
                                    <span class="badge badge-success">Validé</span>
                                @elseif($paiement->statut == 'en_attente')
                                    <span class="badge badge-warning">En attente</span>
                                @else
                                    <span class="badge badge-danger">Refusé</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Aucun paiement trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique des paiements par mois
const paiementsCtx = document.getElementById('paiementsChart').getContext('2d');
new Chart(paiementsCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($evolutionPaiements->pluck('mois')) !!},
        datasets: [{
            label: 'Nombre de paiements',
            data: {!! json_encode($evolutionPaiements->pluck('total')) !!},
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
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

// Graphique des paiements par mode
const modeCtx = document.getElementById('modeChart').getContext('2d');
new Chart(modeCtx, {
    type: 'pie',
    data: {
        labels: {!! json_encode($paiementsParMode->pluck('mode_paiement')) !!},
        datasets: [{
            data: {!! json_encode($paiementsParMode->pluck('total')) !!},
            backgroundColor: [
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
                'rgb(255, 205, 86)',
                'rgb(75, 192, 192)',
                'rgb(153, 102, 255)'
            ]
        }]
    },
    options: {
        responsive: true
    }
});
</script>
@endpush
@endsection 