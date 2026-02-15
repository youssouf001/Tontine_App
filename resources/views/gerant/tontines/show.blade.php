{{-- filepath: resources/views/gerant/tontines/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h3 class="mb-0">Détails de la Tontine</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{ $tontine->nom }}</p>
            <p><strong>Montant :</strong> {{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</p>
            <p><strong>Fréquence :</strong> {{ ucfirst($tontine->frequence) }}</p>
            <p><strong>Date de début :</strong> {{ \Carbon\Carbon::parse($tontine->date_debut)->format('d/m/Y') }}</p>
            <p><strong>Date de fin :</strong> {{ \Carbon\Carbon::parse($tontine->date_fin)->format('d/m/Y') }}</p>
            <p><strong>Nombre de membres autorisé :</strong> {{ $tontine->nombre_membres }}</p>
            <p><strong>Statut :</strong>
                @if($tontine->statut === 'en_cours')
                    <span class="badge bg-success">En cours</span>
                @elseif($tontine->statut === 'terminee')
                    <span class="badge bg-warning text-dark">Terminée</span>
                @elseif($tontine->statut === 'en_attente')
                    <span class="badge bg-secondary">En attente</span>
                @else
                    <span class="badge bg-light text-dark">{{ ucfirst($tontine->statut) }}</span>
                @endif
            </p>
            @if(!empty($tontine->description))
                <p><strong>Description :</strong> {{ $tontine->description }}</p>
            @endif
            <a href="{{ route('gerant.tontines.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
        </div>
    </div>
</div>
@endsection
