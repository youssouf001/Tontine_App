@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mes Paiements</h1>
    </div>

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

    <!-- Liste des Paiements -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Historique des Paiements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle fs-5">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Tontine</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paiements as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                            <td>{{ $paiement->tour->nom }}</td>
                            <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                            <td>
                                @if($paiement->statut == 'en_attente')
                                    <span class="badge bg-warning text-dark">À payer</span>
                                @elseif($paiement->statut == 'valide')
                                    <span class="badge bg-success">Payé</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($paiement->statut) }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('member.paiements.show', $paiement) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Aucun paiement trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $paiements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
