@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Paiement</h1>
        <div>
            <a href="{{ route('admin.paiements.edit', $paiement->id) }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Modifier
            </a>
            <a href="{{ route('admin.payments.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informations du Paiement -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Membre:</strong> {{ $paiement->member->name }}</p>
                            <p><strong>Tour:</strong> {{ $paiement->tour->titre }}</p>
                            <p><strong>Gérant:</strong> {{ $paiement->gerant->name }}</p>
                            <p><strong>Date de paiement:</strong> {{ $paiement->date_paiement->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Montant:</strong> {{ number_format($paiement->montant, 0, ',', ' ') }} XOF</p>
                            <p><strong>Mode de paiement:</strong> {{ $paiement->mode_paiement }}</p>
                            <p><strong>Statut:</strong> 
                                @if($paiement->statut == 'valide')
                                    <span class="badge badge-success">Validé</span>
                                @elseif($paiement->statut == 'en_attente')
                                    <span class="badge badge-warning">En attente</span>
                                @else
                                    <span class="badge badge-danger">Refusé</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Description:</strong></p>
                            <p>{{ $paiement->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations du Membre -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Membre</h6>
                </div>
                <div class="card-body">
                    <p><strong>Nom:</strong> {{ $paiement->member->name }}</p>
                    <p><strong>Email:</strong> {{ $paiement->member->email }}</p>
                    <p><strong>Téléphone:</strong> {{ $paiement->member->phone }}</p>
                    <p><strong>Statut:</strong> 
                        @if($paiement->member->is_active)
                            <span class="badge badge-success">Actif</span>
                        @else
                            <span class="badge badge-danger">Inactif</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Informations du Tour -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Tour</h6>
                </div>
                <div class="card-body">
                    <p><strong>Titre:</strong> {{ $paiement->tour->titre }}</p>
                    <p><strong>Date de début:</strong> {{ $paiement->tour->date_debut->format('d/m/Y') }}</p>
                    <p><strong>Date de fin:</strong> {{ $paiement->tour->date_fin->format('d/m/Y') }}</p>
                    <p><strong>Montant:</strong> {{ number_format($paiement->tour->montant, 0, ',', ' ') }} XOF</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 