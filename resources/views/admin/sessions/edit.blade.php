@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Modifier la session</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('admin.sessions.update', $session) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="tontine_id">Tontine liée <span class="text-danger">*</span></label>
                            <select name="tontine_id" id="tontine_id" class="form-control" required>
                                <option value="">-- Sélectionner une tontine --</option>
                                @foreach($tontines as $tontine)
                                    <option value="{{ $tontine->id }}" {{ (old('tontine_id', $session->tontine_id) == $tontine->id) ? 'selected' : '' }}>
                                        {{ $tontine->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nom">Nom de la session <span class="text-danger">*</span></label>
                            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $session->nom) }}" required autofocus>
                        </div>
                        <div class="form-group mb-3">
                            <label for="date_debut">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ old('date_debut', $session->date_debut) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="date_fin">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ old('date_fin', $session->date_fin) }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="statut">Statut <span class="text-danger">*</span></label>
                            <select name="statut" id="statut" class="form-control" required>
                                <option value="en_cours" {{ old('statut', $session->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="terminee" {{ old('statut', $session->statut) == 'terminee' ? 'selected' : '' }}>Terminée</option>
                                <option value="en_attente" {{ old('statut', $session->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $session->description) }}</textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.sessions.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-warning">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
