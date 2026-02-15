@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la session</h1>

<form action="{{ route('gerant.sessions.update', $session->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nom" class="form-label">Nom de la session</label>
        <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $session->nom) }}" required>
    </div>

    <div class="mb-3">
        <label for="tontine_id" class="form-label">Tontine</label>
        <select class="form-select" id="tontine_id" name="tontine_id" required>
            @foreach($tontines as $tontine)
            <option value="{{ $tontine->id }}" {{ old('tontine_id', $session->tontine_id) == $tontine->id ? 'selected' : '' }}>{{ $tontine->nom }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="date_debut" class="form-label">Date de début</label>
        <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ old('date_debut', $session->date_debut) }}" required>
    </div>

    <div class="mb-3">
        <label for="date_fin" class="form-label">Date de fin</label>
        <input type="date" class="form-control" id="date_fin" name="date_fin" value="{{ old('date_fin', $session->date_fin) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Modifier</button>
    <a href="{{ route('gerant.sessions.index') }}" class="btn btn-secondary">Annuler</a>
</form>
</div>
@endsection