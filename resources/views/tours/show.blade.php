@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du Tour</h1>
    <p><strong>Nom :</strong> {{ $tour->nom }}</p>
    <p><strong>Description :</strong> {{ $tour->description }}</p>
    <p><strong>Montant :</strong> {{ $tour->montant }} XOF</p>
    <p><strong>Date début :</strong> {{ $tour->date_debut->format('d/m/Y') }}</p>
    <p><strong>Date fin :</strong> {{ $tour->date_fin->format('d/m/Y') }}</p>
    <p><strong>Statut :</strong> {{ $tour->statut }}</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('tours.tirage', $tour->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Tirer le bénéficiaire</button>
    </form>

    <h3 class="mt-4">Participants</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Ordre</th>
                <th>Statut</th>
                <th>Date paiement</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tour->participants as $participant)
                <tr>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->pivot->ordre }}</td>
                    <td>{{ $participant->pivot->statut }}</td>
                    <td>{{ $participant->pivot->date_paiement ? \Carbon\Carbon::parse($participant->pivot->date_paiement)->format('d/m/Y') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
