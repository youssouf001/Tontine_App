@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Demandes d'adhésion pour la tontine : <strong>{{ $tontine->nom }}</strong></h2>
    <a href="{{ route('gerant.tontines.index') }}" class="btn btn-secondary mb-3">&larr; Retour à mes tontines</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Statistiques de capacité -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Capacité totale</h5>
                    <h3>{{ $tontine->nombre_membres }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Membres validés</h5>
                    <h3>{{ $nbMembresValides }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h5 class="card-title">Demandes en attente</h5>
                    <h3>{{ $nbDemandesEnAttente }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card {{ $placesDisponibles > 0 ? 'bg-info' : 'bg-danger' }} text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Places disponibles</h5>
                    <h3>{{ $placesDisponibles }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if($placesDisponibles <= 0)
        <div class="alert alert-warning">
            <strong>Attention !</strong> Cette tontine est complète. Vous ne pouvez plus accepter de nouvelles demandes d'adhésion.
        </div>
    @endif

    @if($membresEnAttente->count())
        <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date de demande</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membresEnAttente as $key => $membre)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $membre->name }}</td>
                        <td>{{ $membre->email }}</td>
                        <td>{{ $membre->pivot->created_at ? $membre->pivot->created_at->format('d/m/Y H:i') : '' }}</td>
                        <td class="text-center">
                            @if($placesDisponibles > 0)
                                <form action="{{ route('gerant.tontines.demandes.accepter', [$tontine->id, $membre->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Accepter</button>
                                </form>
                            @else
                                <button class="btn btn-success btn-sm" disabled title="Tontine complète">Accepter</button>
                            @endif
                            <form action="{{ route('gerant.tontines.demandes.refuser', [$tontine->id, $membre->id]) }}" method="POST" class="d-inline ms-2">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <div class="alert alert-info">Aucune demande d'adhésion en attente pour cette tontine.</div>
    @endif
</div>
@endsection
