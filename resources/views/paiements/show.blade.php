@extends('layouts.app')

@section('title', 'Détails du Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Paiement</h1>
        <div>
            <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
            <span class="badge badge-{{ $paiement->mode_paiement == 'especes' ? 'success' : ($paiement->mode_paiement == 'virement' ? 'info' : 'warning') }}">
                {{ $paiement->mode_paiement_text }}
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations Générales</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Date de paiement</th>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Montant</th>
                            <td class="font-weight-bold">{{ number_format($paiement->montant, 2, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Référence</th>
                            <td>{{ $paiement->reference ?? 'Non spécifiée' }}</td>
                        </tr>
                        <tr>
                            <th>Date de création</th>
                            <td>{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations du Tour et du Membre</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Tour</th>
                            <td>{{ $paiement->tour->nom }}</td>
                        </tr>
                        <tr>
                            <th>Membre</th>
                            <td>{{ $paiement->membre->nom }} {{ $paiement->membre->prenom }}</td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td>{{ $paiement->membre->telephone ?? 'Non spécifié' }}</td>
                        </tr>
                        <tr>
                            <th>Enregistré par</th>
                            <td>{{ $paiement->createur->name ?? 'Non spécifié' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($paiement->commentaire)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Commentaire</h5>
                        <div class="p-3 bg-light rounded">
                            {{ $paiement->commentaire }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 
 

@section('title', 'Détails du Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Paiement</h1>
        <div>
            <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
            <span class="badge badge-{{ $paiement->mode_paiement == 'especes' ? 'success' : ($paiement->mode_paiement == 'virement' ? 'info' : 'warning') }}">
                {{ $paiement->mode_paiement_text }}
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations Générales</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Date de paiement</th>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Montant</th>
                            <td class="font-weight-bold">{{ number_format($paiement->montant, 2, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Référence</th>
                            <td>{{ $paiement->reference ?? 'Non spécifiée' }}</td>
                        </tr>
                        <tr>
                            <th>Date de création</th>
                            <td>{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations du Tour et du Membre</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Tour</th>
                            <td>{{ $paiement->tour->nom }}</td>
                        </tr>
                        <tr>
                            <th>Membre</th>
                            <td>{{ $paiement->membre->nom }} {{ $paiement->membre->prenom }}</td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td>{{ $paiement->membre->telephone ?? 'Non spécifié' }}</td>
                        </tr>
                        <tr>
                            <th>Enregistré par</th>
                            <td>{{ $paiement->createur->name ?? 'Non spécifié' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($paiement->commentaire)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Commentaire</h5>
                        <div class="p-3 bg-light rounded">
                            {{ $paiement->commentaire }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 
 

@section('title', 'Détails du Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Paiement</h1>
        <div>
            <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
            <span class="badge badge-{{ $paiement->mode_paiement == 'especes' ? 'success' : ($paiement->mode_paiement == 'virement' ? 'info' : 'warning') }}">
                {{ $paiement->mode_paiement_text }}
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations Générales</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Date de paiement</th>
                            <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Montant</th>
                            <td class="font-weight-bold">{{ number_format($paiement->montant, 2, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Référence</th>
                            <td>{{ $paiement->reference ?? 'Non spécifiée' }}</td>
                        </tr>
                        <tr>
                            <th>Date de création</th>
                            <td>{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">Informations du Tour et du Membre</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Tour</th>
                            <td>{{ $paiement->tour->nom }}</td>
                        </tr>
                        <tr>
                            <th>Membre</th>
                            <td>{{ $paiement->membre->nom }} {{ $paiement->membre->prenom }}</td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td>{{ $paiement->membre->telephone ?? 'Non spécifié' }}</td>
                        </tr>
                        <tr>
                            <th>Enregistré par</th>
                            <td>{{ $paiement->createur->name ?? 'Non spécifié' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($paiement->commentaire)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Commentaire</h5>
                        <div class="p-3 bg-light rounded">
                            {{ $paiement->commentaire }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 
 