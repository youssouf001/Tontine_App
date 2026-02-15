@extends('templates.template2.layouts.app')

@section('title', 'Rapports des Prêts')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Rapports des Prêts</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Rapports</a></li>
                        <li class="breadcrumb-item active">Prêts</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total des Prêts</span>
                            <span class="info-box-number">{{ number_format($totalLoans, 2) }} FCFA</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Prêts Actifs</span>
                            <span class="info-box-number">{{ $activeLoans }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Prêts en Retard</span>
                            <span class="info-box-number">{{ $overdueLoans }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-double"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Prêts Remboursés</span>
                            <span class="info-box-number">{{ $completedLoans }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphique -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Évolution des Prêts</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="loansChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des prêts -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Prêts</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Membre</th>
                                            <th>Tontine</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de Remboursement</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($loans as $loan)
                                            <tr>
                                                <td>{{ $loan->created_at->format('d/m/Y') }}</td>
                                                <td>{{ $loan->member->name }}</td>
                                                <td>{{ $loan->tontine->name }}</td>
                                                <td>{{ number_format($loan->amount, 2) }} FCFA</td>
                                                <td>
                                                    @if($loan->status === 'active')
                                                        <span class="badge badge-success">Actif</span>
                                                    @elseif($loan->status === 'overdue')
                                                        <span class="badge badge-danger">En retard</span>
                                                    @else
                                                        <span class="badge badge-info">Remboursé</span>
                                                    @endif
                                                </td>
                                                <td>{{ $loan->repayment_date->format('d/m/Y') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun prêt trouvé</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            {{ $loans->links() }}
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
    const ctx = document.getElementById('loansChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($loanTrends->pluck('month')) !!},
            datasets: [{
                label: 'Nombre de prêts',
                data: {!! json_encode($loanTrends->pluck('count')) !!},
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1,
                yAxisID: 'y'
            }, {
                label: 'Montant total',
                data: {!! json_encode($loanTrends->pluck('total')) !!},
                borderColor: 'rgb(255, 99, 132)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Nombre de prêts'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Montant (FCFA)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
});
</script>
@endpush 