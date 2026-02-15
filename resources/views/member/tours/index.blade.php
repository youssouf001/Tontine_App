@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mes Tontines</h1>
        <a href="{{ route('member.tontines.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle Tontine
        </a>
    </div>

    <!-- Liste des tontines -->
    <div class="card shadow mb-4">
        <div class="card-body">
            @if($tontines->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Montant</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tontines as $tontine)
                                <tr>
                                    <td>{{ $tontine->nom }}</td>
                                    <td>{{ number_format($tontine->montant, 0, ',', ' ') }} XOF</td>
                                    <td>{{ $tontine->date_debut->format('d/m/Y') }}</td>
                                    <td>{{ $tontine->date_fin->format('d/m/Y') }}</td>
                                    <td>
                                        @if($tontine->statut == 'en_cours')
                                            <span class="badge badge-primary">En cours</span>
                                        @elseif($tontine->statut == 'termine')
                                            <span class="badge badge-success">Terminé</span>
                                        @else
                                            <span class="badge badge-danger">Annulé</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('member.tontines.show', $tontine) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($tontine->gerant_id == auth()->id())
                                            <a href="{{ route('member.tontines.edit', $tontine) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('member.tontines.destroy', $tontine) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tontine ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $tontines->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">Vous n'avez pas encore de tontines.</p>
                    <a href="{{ route('member.tontines.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer une tontine
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 