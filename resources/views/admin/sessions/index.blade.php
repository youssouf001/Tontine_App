@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Liste des sessions</h2>
        <a href="{{ route('admin.sessions.create') }}" class="btn btn-success">Nouvelle session</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Exemple d'affichage de sessions --}}
    {{-- Les sessions sont passées par le contrôleur, pas de données fictives ici --}}

    @if(count($sessions))
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom du gérant</th>
                        <th>Nom</th>
                        <th>Tontine</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $key => $session)
                        <tr>
                            <td>{{ $session->tontine->gerant->name }}</td>
                            <td><strong>{{ $session->nom }}</strong></td>
                            <td>
                                @if($session->tontine)
                                    <a href="{{ route('admin.tontines.show', $session->tontine) }}">{{ $session->tontine->nom }}</a>
                                @else
                                    <span class="text-muted">Non liée</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($session->date_debut)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($session->date_fin)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $session->statut === 'en_cours' ? 'success' : ($session->statut === 'terminee' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $session->statut)) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.sessions.show', $session) }}" class="btn btn-sm btn-info mx-1" title="Voir"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-sm btn-warning mx-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.sessions.destroy', $session) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette session ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mx-1" type="submit" title="Supprimer"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">Aucune session trouvée pour le moment.</div>
    @endif
</div>
@endsection
