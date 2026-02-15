@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Performance du gérant : {{ $manager->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.managers.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistiques générales -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $manager->tontines_count ?? 0 }}</h3>
                                    <p>Tontines gérées</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-handshake"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ $manager->members_count ?? 0 }}</h3>
                                    <p>Membres gérés</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $manager->total_payments ?? 0 }} FCFA</h3>
                                    <p>Total des paiements</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ $manager->overdue_payments_count ?? 0 }}</h3>
                                    <p>Paiements en retard</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphiques -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Évolution des paiements</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="paymentsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Répartition des tontines</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="tontinesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des tontines récentes -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Tontines récentes</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Date de création</th>
                                                    <th>Nombre de membres</th>
                                                    <th>Montant total</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($manager->tontines ?? [] as $tontine)
                                                    <tr>
                                                        <td>{{ $tontine->name }}</td>
                                                        <td>{{ $tontine->created_at->format('d/m/Y') }}</td>
                                                        <td>{{ $tontine->members_count }}</td>
                                                        <td>{{ number_format($tontine->total_amount, 0, ',', ' ') }} FCFA</td>
                                                        <td>
                                                            <span class="badge badge-{{ $tontine->status_color }}">
                                                                {{ $tontine->status_label }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center">Aucune tontine trouvée</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des paiements
    var paymentsCtx = document.getElementById('paymentsChart').getContext('2d');
    var paymentsChart = new Chart(paymentsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($paymentLabels ?? []) !!},
            datasets: [{
                label: 'Paiements',
                data: {!! json_encode($paymentData ?? []) !!},
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Graphique des tontines
    var tontinesCtx = document.getElementById('tontinesChart').getContext('2d');
    var tontinesChart = new Chart(tontinesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($tontineLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($tontineData ?? []) !!},
                backgroundColor: [
                    'rgb(54, 162, 235)',
                    'rgb(255, 99, 132)',
                    'rgb(255, 205, 86)',
                    'rgb(75, 192, 192)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
@endpush 