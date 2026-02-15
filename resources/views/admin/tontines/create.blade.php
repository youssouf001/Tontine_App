@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Créer une nouvelle tontine</h4>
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
                    <form method="POST" action="{{ route('admin.tontines.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="gerant_id">Gérant responsable</label>
                            <select name="gerant_id" id="gerant_id" class="form-control">
                                <option value="">-- Aucun --</option>
                                @foreach($gerants as $gerant)
                                    <option value="{{ $gerant->id }}" {{ old('gerant_id') == $gerant->id ? 'selected' : '' }}>
                                        {{ $gerant->name }} ({{ $gerant->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                            <label for="nom">Nom de la tontine <span class="text-danger">*</span></label>
                            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required autofocus>
                        </div>
                        <div class="form-group mb-3">
                            <label for="montant">Montant (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" name="montant" id="montant" class="form-control" value="{{ old('montant') }}" min="1000" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="frequence">Fréquence <span class="text-danger">*</span></label>
                            <select name="frequence" id="frequence" class="form-control" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="hebdomadaire" {{ old('frequence') == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
                                <option value="mensuelle" {{ old('frequence') == 'mensuelle' ? 'selected' : '' }}>Mensuelle</option>
                                <option value="trimestrielle" {{ old('frequence') == 'trimestrielle' ? 'selected' : '' }}>Trimestrielle</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="date_debut">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ old('date_debut') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="date_fin">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ old('date_fin') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="statut">Statut <span class="text-danger">*</span></label>
                            <select name="statut" id="statut" class="form-control" required>
                                <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="terminee" {{ old('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                                <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.tontines.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success">Créer la tontine</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
