@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport Financier</h1>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalPaiements, 2) }} FCFA</div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($paiementsMoisCourant, 2) }} FCFA</div>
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
        <div class="col-xl-8 col-lg-7">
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
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Mode de Paiement</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4">
                        <canvas id="paiementsParMode"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableaux -->
    <div class="row">
        <!-- Derniers paiements -->
        <div class="col-xl-6">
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
                                @foreach($derniersPaiements as $paiement)
                                <tr>
                                    <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                                    <td>{{ $paiement->membre->nom }}</td>
                                    <td>{{ number_format($paiement->montant, 2) }} FCFA</td>
                                    <td>{{ $paiement->mode_paiement }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paiements en retard -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Paiements en Retard</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Date Échéance</th>
                                    <th>Membre</th>
                                    <th>Montant</th>
                                    <th>Jours de Retard</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paiementsEnRetard as $paiement)
                                <tr>
                                    <td>{{ $paiement->date_echeance->format('d/m/Y') }}</td>
                                    <td>{{ $paiement->membre->nom }}</td>
                                    <td>{{ number_format($paiement->montant, 2) }} FCFA</td>
                                    <td>{{ $paiement->date_echeance->diffInDays(now()) }}</td>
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
            label: 'Montant des Paiements',
            data: evolutionData.map(item => item.total),
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Graphique de répartition par mode
const ctxMode = document.getElementById('paiementsParMode').getContext('2d');
new Chart(ctxMode, {
    type: 'pie',
    data: {
        labels: modeData.map(item => item.mode_paiement),
        datasets: [{
            data: modeData.map(item => item.montant_total),
            backgroundColor: [
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
                'rgb(255, 205, 86)'
            ]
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