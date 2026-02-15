@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Mes sessions</h2>
        <a href="{{ route('gerant.sessions.create') }}" class="btn btn-success">Nouvelle session</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($sessions) && $sessions->count())
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Tontine</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $key => $session)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><strong>{{ $session->nom }}</strong></td>
                            <td>{{ $session->tontine->nom ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($session->date_debut)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($session->date_fin)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $session->statut === 'en_cours' ? 'success' : ($session->statut === 'terminee' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $session->statut)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('gerant.sessions.show', $session->id) }}" class="btn btn-sm btn-info" title="Détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('gerant.sessions.edit', $session->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('gerant.sessions.destroy', $session->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette session ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" title="Supprimer"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">
            Aucune session trouvée pour le moment.
        </div>
    @endif
</div>
@endsection
