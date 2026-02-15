@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des Paiements</h1>
    </div>

    <!-- Tableau des paiements -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Membre</th>
                            <th>Tontine</th>
                            <th>Montant</th>
                            <th>Mode de Paiement</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paiements as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                            <td>{{ $paiement->membre->nom ?? ($paiement->membre->getFullNameAttribute() ?? '-') }}</td>
                            <td>{{ $paiement->tour->nom ?? '-' }}</td>
                            <td>{{ number_format($paiement->montant, 2) }} FCFA</td>
                            <td>{{ $paiement->mode_paiement }}</td>
                            <td>
                                @if($paiement->statut === 'valide')
                                    <span class="text-xs font-weight-bold text-success text-uppercase mb-1">Validé</span>
                                @elseif($paiement->statut === 'en_attente')
                                <span class="text-xs font-weight-bold text-warning text-uppercase mb-1">En attente</span>
                                @else
                                <span class="text-xs font-weight-bold text-danger text-uppercase mb-1">Refusé</span>
                                @endif
                            </td>
                            <td>
                                @if($paiement->statut === 'en_attente')
                                    <form action="{{ route('gerant.paiements.valider', $paiement->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Valider</button>
                                    </form>
                                    <form action="{{ route('gerant.paiements.refuser', $paiement->id) }}" method="POST" style="display:inline-block; margin-left:5px;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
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