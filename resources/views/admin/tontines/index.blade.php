@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fas fa-users"></i> Liste des tontines</h2>
        <a href="{{ route('admin.tontines.create') }}" class="btn btn-success shadow"><i class="fas fa-plus"></i> Nouvelle tontine</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($tontines->count())
        <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="thead-dark">
                <tr>
                    <th>Nom du gérant</th>
                    <th>Tontine</th>
                    {{-- <th>Montant</th>
                    <th>Fréquence</th>
                    <th>Date début</th>
                    <th>Date fin</th> --}}
                    <th>Statut</th>
                    <th>Sessions</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tontines as $key => $tontine)
                    <tr>
                        <td>{{ $tontine->gerant->name }}</td>
                        <td><strong>{{ $tontine->nom }}</strong></td>
                        {{-- <td>{{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ ucfirst($tontine->frequence) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_fin)->format('d/m/Y') }}</td> --}}
                        <td>
                            <span class="badge badge-{{ $tontine->statut === 'en_cours' ? 'warning' : ($tontine->statut === 'terminee' ? 'success' : 'secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $tontine->statut)) }}
                            </span>
                        </td>
                        <td>
                            @php $sessions = $tontine->sessions ?? ($tontine->sessions() ? $tontine->sessions : []); @endphp
                            @if(isset($tontine->sessions) && count($tontine->sessions))
                                <ul class="mb-0 pl-3">
                                    @foreach($tontine->sessions as $session)
                                        <li>
                                            <a href="{{ route('admin.sessions.show', $session) }}">{{ $session->nom }}</a>
                                            {{-- <span class="badge badge-{{ $session->statut === 'en_cours' ? 'success' : ($session->statut === 'terminee' ? 'secondary' : 'warning') }} ml-1">
                                                {{ ucfirst(str_replace('_', ' ', $session->statut)) }}
                                            </span> --}}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">Aucune</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.tontines.show', $tontine) }}" class="btn btn-sm btn-info mx-1" title="Voir"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.tontines.edit', $tontine) }}" class="btn btn-sm btn-warning mx-1" title="Modifier"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.tontines.destroy', $tontine) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette tontine ?');">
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
        <div class="d-flex justify-content-center mt-3">
            {{ $tontines->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">Aucune tontine trouvée.</div>
    @endif
</div>
@endsection
