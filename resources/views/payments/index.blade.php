@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fs-2">Mes paiements</h1>

    {{-- Cartes de résumé --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Total payé</h6>
                        <h3 class="mb-0">
                            {{ number_format($paiements->where('statut', 'valide')->sum('montant'), 0, ',', ' ') }} XOF
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-hourglass-half fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">En attente</h6>
                        <h3 class="mb-0">
                            {{ $paiements->where('statut', 'en_attente')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-times-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Rejetés</h6>
                        <h3 class="mb-0">
                            {{ $paiements->where('statut', 'rejeté')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des paiements --}}
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle fs-5">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Tour</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Statut</th>
                            <th>Référence</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paiements as $paiement)
                            <tr>
                                <td>{{ $paiement->date_paiement ? \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $paiement->tour->nom ?? '-' }}</td>
                                <td>{{ number_format($paiement->montant, 0, ',', ' ') }} XOF</td>
                                <td>{{ ucfirst($paiement->mode_paiement) }}</td>
                                <td>
                                    @if($paiement->statut == 'valide')
                                        <span class="badge bg-success">Validé</span>
                                    @elseif($paiement->statut == 'en_attente')
                                        <span class="badge bg-warning text-dark">En attente</span>
                                    @else
                                        <span class="badge bg-danger">Rejeté</span>
                                    @endif
                                </td>
                                <td>{{ $paiement->reference ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Aucun paiement trouvé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
