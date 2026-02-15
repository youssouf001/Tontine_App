@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Détails du Paiement</h5>
                    <a href="{{ route('member.paiements.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tontine:</strong> {{ $paiement->tour->nom }}</p>
                            <p><strong>Montant:</strong> {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</p>
                            <p><strong>Date de paiement:</strong> {{ $paiement->date_paiement->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Mode de paiement:</strong> {{ $paiement->mode_paiement }}</p>
                            <p><strong>Statut:</strong>
                                @if($paiement->statut === 'en_attente')
                                    <span class="text-xs font-weight-bold text-warning text-uppercase mb-1">En attente</span>
                                @elseif($paiement->statut === 'valide')
                                    <span class="text-xs font-weight-bold text-success text-uppercase mb-1">Validé</span>
                                @else
                                    <span class="text-xs font-weight-bold text-danger text-uppercase mb-1">Refusé</span>
                                @endif
                            </p>
                            @if($paiement->reference)
                                <p><strong>Référence:</strong> {{ $paiement->reference }}</p>
                            @endif
                        </div>
                    </div>

                    @if($paiement->commentaire)
                        <div class="row mt-3">
                            <div class="col-12">
                                <p><strong>Commentaire:</strong></p>
                                <p>{{ $paiement->commentaire }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection