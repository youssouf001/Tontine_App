@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fs-2">Tontines disponibles</h1>

    {{-- Cartes de résumé --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-list fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Total Tontines</h6>
                        <h3 class="mb-0">{{ $tontines->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-users fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Total Membres</h6>
                        <h3 class="mb-0">
                            {{ $tontines->sum(fn($t) => $t->membres()->wherePivot('statut', 'valide')->count()) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-chair fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Places Disponibles</h6>
                        <h3 class="mb-0">
                            {{ $tontines->sum(fn($t) => max($t->nombre_membres - $t->membres()->wherePivot('statut', 'valide')->count() - $t->membres()->wherePivot('statut', 'en_attente')->count(), 0)) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success fs-5">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fs-5">{{ session('error') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle fs-5">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Montant</th>
                            <th>Fréquence</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Statut</th>
                            <th>Capacité</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($tontines as $tontine)
                        @php
                            $isMember = auth()->user()->member;
                            $pivot = null;
                            if ($isMember) {
                                $pivot = $tontine->membres->firstWhere('id', $isMember->id)?->pivot;
                            }
                            $nbMembresValides = $tontine->membres()->wherePivot('statut', 'valide')->count();
                            $nbDemandesEnAttente = $tontine->membres()->wherePivot('statut', 'en_attente')->count();
                            $totalDemandes = $nbMembresValides + $nbDemandesEnAttente;
                            $placesDisponibles = $tontine->nombre_membres - $totalDemandes;
                            $isFull = $totalDemandes >= $tontine->nombre_membres;
                        @endphp
                        <tr>
                            <td>{{ $tontine->nom }}</td>
                            <td>{{ number_format($tontine->montant, 0, ',', ' ') }} XOF</td>
                            <td>{{ ucfirst($tontine->frequence) }}</td>
                            <td>{{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($tontine->date_fin)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $tontine->statut === 'en_cours' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $tontine->statut)) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <small class="text-muted">{{ $nbMembresValides }}/{{ $tontine->nombre_membres }} membres</small>
                                    @if($isFull)
                                        <span class="badge bg-danger fs-6">Complète</span>
                                    @else
                                        <span class="badge bg-success fs-6">{{ $placesDisponibles }} places</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($isMember)
                                    @if(!$pivot || ($pivot && $pivot->statut === 'refuse'))
                                        @if($isFull)
                                            <button class="btn btn-secondary btn-sm fs-5" disabled title="Tontine complète">
                                                Tontine pleine
                                            </button>
                                        @else
                                            <form action="{{ route('member.tontines.demanderAdhesion', $tontine->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm fs-5">Demander à rejoindre</button>
                                            </form>
                                        @endif
                                    @elseif($pivot->statut === 'en_attente')
                                        <span class="badge bg-warning text-dark fs-5">Demande en attente</span>
                                    @elseif($pivot->statut === 'valide')
                                        <span class="badge bg-success fs-5">Déjà membre</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
