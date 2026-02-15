@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Tours</h1>
        <a href="{{ route('admin.tours.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Ajouter un Tour
        </a>
    </div>

    <!-- Liste des Tours -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Tours</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Gérant</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Montant</th>
                            <th>Participants Bénéficiaires</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tours as $tour)
                        <tr>
                            <td>{{ $tour->nom }}</td>
                            <td>{{ $tour->tontine->gerant->name ?? $tour->gerant->name ?? 'Non assigné' }}</td>
                            <td>{{ $tour->date_debut->format('d/m/Y') }}</td>
                            <td>{{ $tour->date_fin->format('d/m/Y') }}</td>
                            <td>{{ number_format($tour->montant, 0, ',', ' ') }} XOF</td>
                            <td>{{ $tour->beneficiaire->first_name ?? $tour->beneficiaire->last_name ?? 'Aucun bénéficiaire' }}</td>
                            <td>
                                @if($tour->date_fin >= now())
                                    <span class="text-warning">En cours</span>
                                @else
                                    <span class="text-success">Terminé</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tours.show', $tour->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.tours.edit', $tour->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.tours.destroy', $tour->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tour ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Aucun tour trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $tours->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
