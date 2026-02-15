@extends('templates.template2.layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Statistiques des Membres</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Membres</a></li>
                        <li class="breadcrumb-item active">Statistiques</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Vue d'ensemble</h3>
                        </div>
                        <div class="card-body">
                            <!-- Statistiques générales -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total des membres</span>
                                            <span class="info-box-number">{{ $totalMembers }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-money-bill"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total des paiements</span>
                                            <span class="info-box-number">{{ number_format($totalPayments, 2) }} FCFA</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-hand-holding-usd"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total des cotisations</span>
                                            <span class="info-box-number">{{ number_format($totalContributions, 2) }} FCFA</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Paiements en retard</span>
                                            <span class="info-box-number">{{ $overduePayments }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Graphiques -->
                            <div class="row">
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
                                            <h3 class="card-title">Évolution des cotisations</h3>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="contributionsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top 5 des membres -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Top 5 des membres les plus actifs</h3>
                                        </div>
                                        <div class="card-body table-responsive p-0">
                                            <table class="table table-hover text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>Membre</th>
                                                        <th>Total des paiements</th>
                                                        <th>Total des cotisations</th>
                                                        <th>Paiements en retard</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($topMembers as $member)
                                                    <tr>
                                                        <td>{{ $member->name }}</td>
                                                        <td>{{ number_format($member->total_payments, 2) }} FCFA</td>
                                                        <td>{{ number_format($member->total_contributions, 2) }} FCFA</td>
                                                        <td>{{ $member->overdue_payments }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">Aucun membre trouvé</td>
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
    </section>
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
            labels: @json($paymentLabels),
            datasets: [{
                label: 'Paiements',
                data: @json($paymentData),
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Graphique des cotisations
    var contributionsCtx = document.getElementById('contributionsChart').getContext('2d');
    var contributionsChart = new Chart(contributionsCtx, {
        type: 'line',
        data: {
            labels: @json($contributionLabels),
            datasets: [{
                label: 'Cotisations',
                data: @json($contributionData),
                borderColor: 'rgb(54, 162, 235)',
                tension: 0.1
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