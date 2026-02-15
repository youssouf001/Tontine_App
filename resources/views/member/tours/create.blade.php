@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Créer une Tontine</h1>
        <a href="{{ route('member.tontines.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Formulaire -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('member.tontines.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="nom">Nom de la tontine</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                           id="nom" name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="montant">Montant de la cotisation (FCFA)</label>
                    <input type="number" class="form-control @error('montant') is-invalid @enderror" 
                           id="montant" name="montant" value="{{ old('montant') }}" min="1000" required>
                    @error('montant')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_debut">Date de début</label>
                    <input type="date" class="form-control @error('date_debut') is-invalid @enderror" 
                           id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                    @error('date_debut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" class="form-control @error('date_fin') is-invalid @enderror" 
                           id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                    @error('date_fin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Créer la tontine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Validation des dates
    document.addEventListener('DOMContentLoaded', function() {
        const dateDebut = document.getElementById('date_debut');
        const dateFin = document.getElementById('date_fin');
        
        // Définir la date minimale pour la date de début (aujourd'hui)
        const today = new Date().toISOString().split('T')[0];
        dateDebut.min = today;
        
        // Mettre à jour la date minimale de fin quand la date de début change
        dateDebut.addEventListener('change', function() {
            dateFin.min = this.value;
            if (dateFin.value && dateFin.value < this.value) {
                dateFin.value = this.value;
            }
        });
    });
</script>
@endpush 