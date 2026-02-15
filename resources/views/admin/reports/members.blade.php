@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rapport des Membres</h1>
    </div>

    <!-- Statistiques -->
    <div class="row">
        <!-- Total des Membres -->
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

        <!-- Membres Actifs -->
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
    </div>

    <!-- Graphiques -->
    <div class="row">
        <!-- Répartition par Gérant -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des Membres par Gérant</h6>
                </div>
                <div class="card-body">
                    <canvas id="gerantsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Statut des Membres -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statut des Membres</h6>
                </div>
                <div class="card-body">
                    <canvas id="statutChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des Membres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Membres</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Gérant</th>
                            <th>Statut</th>
                            <th>Dernier Paiement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($membersParGerant as $gerant)
                            @foreach($gerant->members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone }}</td>
                                <td>{{ $gerant->name }}</td>
                                <td>
                                    @if($member->is_active)
                                        <span class="badge badge-success">Actif</span>
                                    @else
                                        <span class="badge badge-danger">Inactif</span>
                                    @endif
                                </td>
                                <td>
                                    @if($member->paiements->isNotEmpty())
                                        {{ $member->paiements->first()->date_paiement->format('d/m/Y') }}
                                    @else
                                        Aucun paiement
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun membre trouvé</td>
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
// Graphique des membres par gérant
const gerantsCtx = document.getElementById('gerantsChart').getContext('2d');
new Chart(gerantsCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($membersParGerant->pluck('name')) !!},
        datasets: [{
            label: 'Nombre de membres',
            data: {!! json_encode($membersParGerant->pluck('members_count')) !!},
            backgroundColor: 'rgb(75, 192, 192)'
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

// Graphique du statut des membres
const statutCtx = document.getElementById('statutChart').getContext('2d');
new Chart(statutCtx, {
    type: 'pie',
    data: {
        labels: ['Actifs', 'Inactifs'],
        datasets: [{
            data: [{{ $activeMembers }}, {{ $totalMembers - $activeMembers }}],
            backgroundColor: [
                'rgb(75, 192, 192)',
                'rgb(255, 99, 132)'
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