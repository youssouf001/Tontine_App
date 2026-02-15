@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Tour</h1>
        <div>
            <a href="{{ route('admin.tours.edit', $tour->id) }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Modifier
            </a>
            <a href="{{ route('admin.tours.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informations du Tour -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Tour</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Titre:</strong> {{ $tour->titre }}</p>
                            <p><strong>Gérant:</strong> {{ $tour->gerant->name ?? 'Non assigné' }}</p>
                            <p><strong>Date de début:</strong> {{ $tour->date_debut->format('d/m/Y') }}</p>
                            <p><strong>Date de fin:</strong> {{ $tour->date_fin->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Montant:</strong> {{ number_format($tour->montant, 0, ',', ' ') }} XOF</p>
                            <p><strong>Statut:</strong> 
                                @if($tour->date_fin >= now())
                                    <span class="badge badge-success">En cours</span>
                                @else
                                    <span class="badge badge-warning">Terminé</span>
                                @endif
                            </p>
                            <p><strong>Nombre de participants:</strong> {{ $tour->participants_count }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Description:</strong></p>
                            <p>{{ $tour->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $tour->paiements->count() }}</h3>
                                    <p>Paiements</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ number_format($tour->paiements->sum('montant'), 0, ',', ' ') }}</h3>
                                    <p>XOF Collectés</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des Participants -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Participants</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th>Dernier Paiement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tour->members as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>
                                @if($member->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </td>
                            <td>
                                @if($member->paiements->isNotEmpty())
                                    {{ $member->paiements->first()->date_paiement->format('d/m/Y') }}
                                @else
                                    Aucun paiement
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Aucun participant</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 