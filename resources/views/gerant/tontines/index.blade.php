@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Mes tontines</h2>
        <a href="{{ route('gerant.tontines.create') }}" class="btn btn-success">Nouvelle tontine</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($tontines->count())
        <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Montant</th>
                    <th>Fréquence</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    <th>Capacité</th>
                    <th>Demandes d'adhésion</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tontines as $key => $tontine)
                    @php
                        $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
                        $nbDemandesEnAttente = $tontine->membresEnAttente->count();
                        $totalDemandes = $nbMembresValides + $nbDemandesEnAttente;
                        $placesDisponibles = $tontine->nombre_membres - $totalDemandes;
                        $isFull = $totalDemandes >= $tontine->nombre_membres;
                    @endphp
                    <tr>
                        <td>{{ $tontines->firstItem() + $key }}</td>
                        <td><strong>{{ $tontine->nom }}</strong></td>
                        <td>{{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ ucfirst($tontine->frequence) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($tontine->date_fin)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $tontine->statut === 'en_cours' ? 'success' : ($tontine->statut === 'terminee' ? 'secondary' : 'warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $tontine->statut)) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <small class="text-muted">{{ $nbMembresValides }}/{{ $tontine->nombre_membres }} membres</small>
                                @if($isFull)
                                    <span class="badge bg-danger">Complète</span>
                                @else
                                    <span class="badge bg-success">{{ $placesDisponibles }} places</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($tontine->membresEnAttente->count())
                                <a href="{{ route('gerant.tontines.demandes', $tontine->id) }}" class="btn btn-sm btn-warning">
                                    {{ $tontine->membresEnAttente->count() }} en attente
                                </a>
                            @else
                                <span class="badge bg-success">Aucune</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('gerant.tontines.show', $tontine) }}" class="btn btn-sm btn-info mx-1" title="Voir"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('gerant.tontines.edit', $tontine) }}" class="btn btn-sm btn-warning mx-1" title="Modifier"><i class="fas fa-edit"></i></a>
                            <a href="{{ route('gerant.tontines.members', $tontine) }}" class="btn btn-sm btn-primary mx-1" title="Membres">
                                <i class="fas fa-users"></i> Membres
                            </a>
                            <form action="{{ route('gerant.tontines.destroy', $tontine) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette tontine ?');">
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
