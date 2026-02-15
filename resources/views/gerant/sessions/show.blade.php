@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Détails de la Session</h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $session->nom ?? 'Nom de la session' }}</h5>
                <p class="card-text"><strong>Date de début :</strong> {{ $session->date_debut ?? '-' }}</p>
                <p class="card-text"><strong>Date de fin :</strong> {{ $session->date_fin ?? '-' }}</p>
                <p class="card-text"><strong>Statut :</strong> {{ $session->statut ?? '-' }}</p>
                <p class="card-text"><strong>Description :</strong> {{ $session->description ?? '-' }}</p>
            </div>
        </div>

        <h3>Tours de la session : {{ $session->nom }}</h3>
        <div class="card">
        <p>Cette session contient {{ $session->tours->count() }} tours.</p>
        <ul>
            @foreach ($session->tours as $tour)
                <li> {{ $tour->nom }} - Statut : {{ $tour->statut }}</li>
            @endforeach
        </ul>
        </div>
        <a href="{{ route('gerant.sessions.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
    </div>
@endsection
