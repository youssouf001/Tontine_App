@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport des Membres</h1>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Total des membres -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Membres</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMembers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Membres actifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Membres Actifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeMembers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Membres inactifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Membres Inactifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $inactiveMembers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row">
        <!-- Répartition par âge -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Âge</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="repartitionAge"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition par genre -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Genre</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="repartitionGenre"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableaux -->
    <div class="row">
        <!-- Derniers membres -->
        <div class="col-xl-6">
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
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($derniersMembres as $membre)
                                <tr>
                                    <td>{{ $membre->nom }}</td>
                                    <td>{{ $membre->email }}</td>
                                    <td>{{ $membre->telephone }}</td>
                                    <td>
                                        <span class="badge badge-{{ $membre->is_active ? 'success' : 'warning' }}">
                                            {{ $membre->is_active ? 'Actif' : 'Inactif' }}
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

        <!-- Membres avec paiements en retard -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Membres avec Paiements en Retard</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Membre</th>
                                    <th>Nombre de Paiements</th>
                                    <th>Montant Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($membresEnRetard as $membre)
                                <tr>
                                    <td>{{ $membre->nom }}</td>
                                    <td>{{ $membre->paiements->count() }}</td>
                                    <td>{{ number_format($membre->paiements->sum('montant'), 2) }} FCFA</td>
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
const ageData = @json($repartitionAge);
const genreData = @json($repartitionGenre);

// Graphique de répartition par âge
const ctxAge = document.getElementById('repartitionAge').getContext('2d');
new Chart(ctxAge, {
    type: 'bar',
    data: {
        labels: ageData.map(item => `${item.age} ans`),
        datasets: [{
            label: 'Nombre de Membres',
            data: ageData.map(item => item.total),
            backgroundColor: 'rgba(78, 115, 223, 0.5)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 1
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

// Graphique de répartition par genre
const ctxGenre = document.getElementById('repartitionGenre').getContext('2d');
new Chart(ctxGenre, {
    type: 'pie',
    data: {
        labels: genreData.map(item => item.genre),
        datasets: [{
            data: genreData.map(item => item.total),
            backgroundColor: [
                'rgba(78, 115, 223, 0.5)',
                'rgba(231, 74, 59, 0.5)'
            ],
            borderColor: [
                'rgba(78, 115, 223, 1)',
                'rgba(231, 74, 59, 1)'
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