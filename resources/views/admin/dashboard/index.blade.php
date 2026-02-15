@extends('layouts.app')

@section('title', 'Tableau de Bord Administrateur')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord Administrateur</h1>
        <a href="{{ route('admin.reports.financial') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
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

        <!-- Total des Gérants -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total des Gérants</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalManagers, 0, ',', ' ') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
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
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 350px;">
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
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2" style="height: 350px;">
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
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-primary">Voir tous les paiements</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des gérants -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Liste des Gérants</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Tours</th>
                                    <th>Paiements</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($gerants as $gerant)
                                <tr>
                                    <td>{{ $gerant->name }}</td>
                                    <td>{{ $gerant->email }}</td>
                                    <td>{{ $gerant->tours_count }}</td>
                                    <td>{{ $gerant->paiements_count }}</td>
                                    <td>
                                        <a href="{{ route('admin.managers.show', $gerant->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.managers.edit', $gerant->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Aucun gérant</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.managers.index') }}" class="btn btn-sm btn-primary">Gérer les gérants</a>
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
    const labels = paiementsData.map(item => {
        const date = new Date(item.annee, item.mois - 1);
        return date.toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
    });
    const montants = paiementsData.map(item => item.total);
    const paiementsChart = new Chart(document.getElementById('paiementsChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Montant des paiements (FCFA)',
                data: montants,
                backgroundColor: 'rgba(78, 115, 223, 0.2)',
                borderColor: 'rgba(78, 115, 223, 1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            maintainAspectRatio: false,
        }
    });
    // Données pour le graphique en camembert des paiements
    const paiementsParModeData = @json($paiementsParMode);
    const pieLabels = paiementsParModeData.map(item => {
        if (item.mode_paiement === 'especes') return 'Espèces';
        if (item.mode_paiement === 'virement') return 'Virement';
        if (item.mode_paiement === 'cheque') return 'Chèque';
        return item.mode_paiement;
    });
    const pieMontants = paiementsParModeData.map(item => item.montant_total);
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
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            maintainAspectRatio: false,
            cutout: '70%',
        }
    });
</script>
@endpush