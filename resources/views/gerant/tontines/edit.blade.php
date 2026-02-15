@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Modifier la Tontine</h2>
    <form action="{{ route('admin.tontines.update', $tontine->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom de la tontine</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $tontine->nom) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $tontine->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="montant" class="form-label">Montant</label>
            <input type="number" class="form-control" id="montant" name="montant" value="{{ old('montant', $tontine->montant) }}" required>
        </div>

        <div class="mb-3">
            <label for="frequence" class="form-label">Fréquence</label>
            <select class="form-select" id="frequence" name="frequence" required>
                <option value="hebdomadaire" {{ old('frequence', $tontine->frequence) == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
                <option value="mensuelle" {{ old('frequence', $tontine->frequence) == 'mensuelle' ? 'selected' : '' }}>Mensuelle</option>
                <option value="annuelle" {{ old('frequence', $tontine->frequence) == 'annuelle' ? 'selected' : '' }}>Annuelle</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date de début</label>
            <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ old('date_debut', $tontine->date_debut) }}" required>
        </div>

        <div class="mb-3">
            <label for="nombre_participants" class="form-label">Nombre de participants</label>
            <input type="number" class="form-control" id="nombre_participants" name="nombre_participants" value="{{ old('nombre_participants', $tontine->nombre_participants) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="{{ route('gerant.tontines.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
