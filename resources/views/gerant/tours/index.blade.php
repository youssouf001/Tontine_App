@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des Tours</h1>
        <a href="{{ route('gerant.tours.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Créer un Tour
        </a>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row">
        <!-- Total des tours -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Tours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTours }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tours actifs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tours Actifs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeTours }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tours terminés -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tours Terminés</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $completedTours }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des tours -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Participants</th>
                            <th>Statut</th>
                            <th>Bénéficiaire</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tours as $tour)
                        <tr>
                            <td>{{ $tour->nom }}</td>
                            <td>{{ $tour->date_debut->format('d/m/Y') }}</td>
                            <td>{{ $tour->date_fin->format('d/m/Y') }}</td>
                            <td>{{ $tour->participants_count }}</td>
                            <td>
                                @php
                                    $isTermine = $tour->statut === 'termine';
                                @endphp
                                <span class="badge badge-{{ $isTermine ? 'secondary' : 'warning' }} text-dark">
                                    {{ $isTermine ? 'Terminé' : 'En cours' }}
                                </span>
                            </td>
                            <td>
                                @if($tour->beneficiaire_id && $isTermine)
                                    {{ optional($tour->beneficiaire)->first_name ?? 'Non trouvé' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('gerant.tours.show', $tour->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                @if($tour->statut === 'en_cours')
                                    <a href="{{ route('gerant.tours.edit', $tour->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $tours->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
