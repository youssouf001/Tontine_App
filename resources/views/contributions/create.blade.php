@extends('layouts.app')

@section('title', 'Nouvelle Cotisation')

@section('content')
<div class="container-fluid">
    <!-- En-tête de la page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Nouvelle Cotisation</h1>
            <p class="text-muted">Enregistrez une nouvelle cotisation pour un membre</p>
        </div>
        <a href="{{ route('contributions.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulaire principal -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la Cotisation</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('contributions.store') }}" method="POST" id="contributionForm">
                        @csrf

                        <!-- Sélection du membre -->
                        <div class="mb-4">
                            <label for="member_id" class="form-label">Membre <span class="text-danger">*</span></label>
                            <select class="form-select @error('member_id') is-invalid @enderror" 
                                    id="member_id" name="member_id" required>
                                <option value="">Sélectionnez un membre</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" 
                                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->first_name }} {{ $member->last_name }} 
                                        ({{ $member->phone }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Montant -->
                            <div class="col-md-6 mb-4">
                                <label for="amount" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" value="{{ old('amount') }}" 
                                           min="0" step="100" required>
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date de cotisation -->
                            <div class="col-md-6 mb-4">
                                <label for="contribution_date" class="form-label">Date de Cotisation <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('contribution_date') is-invalid @enderror" 
                                       id="contribution_date" name="contribution_date" 
                                       value="{{ old('contribution_date', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('contribution_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Méthode de paiement -->
                            <div class="col-md-6 mb-4">
                                <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">Sélectionnez une méthode</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                                    <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Virement Bancaire</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div class="col-md-6 mb-4">
                                <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Complétée</option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      maxlength="255">{{ old('description') }}</textarea>
                            <div class="form-text">Maximum 255 caractères</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                <i class="fa fa-times"></i> Annuler
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Informations du membre sélectionné -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Membre</h6>
                </div>
                <div class="card-body">
                    <div id="memberInfo" class="text-center py-4">
                        <p class="text-muted mb-0">Sélectionnez un membre pour voir ses informations</p>
                    </div>
                </div>
            </div>

            <!-- Aide et conseils -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aide et Conseils</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fa fa-info-circle text-info"></i>
                            <strong>Montant :</strong> Entrez le montant exact de la cotisation.
                        </li>
                        <li class="mb-2">
                            <i class="fa fa-info-circle text-info"></i>
                            <strong>Date :</strong> La date par défaut est la date actuelle.
                        </li>
                        <li class="mb-2">
                            <i class="fa fa-info-circle text-info"></i>
                            <strong>Statut :</strong> 
                            <ul class="mt-2">
                                <li><strong>Complétée :</strong> Le paiement est effectué</li>
                                <li><strong>En attente :</strong> Le paiement est prévu</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const memberSelect = document.getElementById('member_id');
    const memberInfo = document.getElementById('memberInfo');

    // Fonction pour charger les informations du membre
    function loadMemberInfo(memberId) {
        if (!memberId) {
            memberInfo.innerHTML = '<p class="text-muted mb-0">Sélectionnez un membre pour voir ses informations</p>';
            return;
        }

        // Ici, vous pouvez ajouter une requête AJAX pour charger les informations du membre
        // Pour l'instant, nous affichons juste un message
        memberInfo.innerHTML = '<p class="text-muted mb-0">Chargement des informations...</p>';
    }

    // Écouter les changements de sélection
    memberSelect.addEventListener('change', function() {
        loadMemberInfo(this.value);
    });

    // Validation du formulaire
    const form = document.getElementById('contributionForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
@endpush

@push('styles')
<style>
.form-label {
    font-weight: 500;
}

.input-group-text {
    background-color: #f8f9fc;
}

.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}

.invalid-feedback {
    font-size: 0.875rem;
}

.list-unstyled li {
    margin-bottom: 0.5rem;
}

.list-unstyled ul {
    padding-left: 1.5rem;
}
</style>
@endpush
@endsection 