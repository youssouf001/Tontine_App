@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Message de bienvenue --}}
    <div class="alert alert-info text-center">
        Bienvenue {{ auth()->user()->name }} sur votre espace membre !
    </div>

    {{-- Cartes de statistiques modernes --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-users fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Tontines</h6>
                        <h3 class="mb-0">{{ $statistiques['total_tontines'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Paiements validés</h6>
                        <h3 class="mb-0">{{ $statistiques['paiements_effectues'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-wallet fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Total payé</h6>
                        <h3 class="mb-0">{{ number_format($statistiques['montant_total_paye'], 0, ',', ' ') }} XOF</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique dynamique (exemple avec données fictives) --}}
    <div class="card mb-4">
        <div class="card-header">Évolution de mes paiements</div>
        <div class="card-body">
            <canvas id="paiementsChart"></canvas>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('paiementsChart').getContext('2d');
        const paiementsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels ?? ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin"]) !!},
                datasets: [{
                    label: 'Montant payé',
                    data: {!! json_encode($data ?? [1000, 2000, 1500, 3000, 2500, 3500]) !!},
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Tontines participées</h6>
                    <a href="{{ route('member.tours.index') }}" class="btn btn-sm btn-primary shadow-sm">Voir tout</a>
                </div>
                <div class="card-body">
                    @if($tours_actifs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Montant</th>
                                        <th>Participants</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tours_actifs as $tour)
                                        <tr>
                                            <td>{{ $tour->nom }}</td>
                                            <td>{{ number_format($tour->montant, 0, ',', ' ') }} XOF</td>
                                            <td>{{ $tour->participants->count() }}</td>
                                            <td>
                                                <a href="{{ route('member.tours.show', $tour) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Aucune tontine pour le moment</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Derniers Paiements</h6>
                    <a href="{{ route('member.paiements.index') }}" class="btn btn-sm btn-primary shadow-sm">Voir tout</a>
                </div>
                <div class="card-body">
                    @if($derniers_paiements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Tour</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($derniers_paiements as $paiement)
                                        <tr>
                                            <td>{{ $paiement->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $paiement->tour->nom }}</td>
                                            <td>{{ number_format($paiement->montant, 0, ',', ' ') }} XOF</td>
                                            <td>
                                                @if($paiement->statut == 'valide')
                                                    <span class="badge badge-success">Validé</span>
                                                @elseif($paiement->statut == 'en_attente')
                                                    <span class="badge badge-warning">En attente</span>
                                                @else
                                                    <span class="badge badge-danger">Rejeté</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Aucun paiement effectué</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
