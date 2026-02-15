@extends('layouts.gerant')

@section('title', 'Rapport des Paiements')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistiques des Paiements</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-money-bill"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total des Paiements</span>
                                    <span class="info-box-number">{{ number_format($montantTotal, 0, ',', ' ') }} FCFA</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Nombre de Paiements</span>
                                    <span class="info-box-number">{{ $totalPaiements }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Liste des Paiements</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Membre</th>
                                    <th>Tour</th>
                                    <th>Montant</th>
                                    <th>Mode de Paiement</th>
                                    <th>Référence</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paiements as $paiement)
                                <tr>
                                    <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                                    <td>{{ $paiement->membre->nom }} {{ $paiement->membre->prenom }}</td>
                                    <td>{{ $paiement->tour->nom }}</td>
                                    <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ ucfirst($paiement->mode_paiement) }}</td>
                                    <td>{{ $paiement->reference ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $paiements->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialisation des filtres
    $('#periode, #statut').change(function() {
        applyFilters();
    });

    $('#search').keyup(function() {
        applyFilters();
    });

    function applyFilters() {
        var periode = $('#periode').val();
        var statut = $('#statut').val();
        var search = $('#search').val();

        // Construire l'URL avec les paramètres
        var url = new URL(window.location.href);
        url.searchParams.set('periode', periode);
        if (statut) url.searchParams.set('statut', statut);
        if (search) url.searchParams.set('search', search);

        // Rediriger vers l'URL avec les filtres
        window.location.href = url.toString();
    }
});
</script>
@endpush 
 
