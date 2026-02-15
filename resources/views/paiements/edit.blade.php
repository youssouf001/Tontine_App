@extends('layouts.app')

@section('title', 'Modifier le Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier le Paiement</h1>
        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('paiements.update', $paiement) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tour_id" class="form-label">Tour <span class="text-danger">*</span></label>
                        <select name="tour_id" id="tour_id" class="form-control @error('tour_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un tour</option>
                            @foreach($tours as $tour)
                                <option value="{{ $tour->id }}" {{ old('tour_id', $paiement->tour_id) == $tour->id ? 'selected' : '' }}>
                                    {{ $tour->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('tour_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="membre_id" class="form-label">Membre <span class="text-danger">*</span></label>
                        <select name="membre_id" id="membre_id" class="form-control @error('membre_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un membre</option>
                            @foreach($membres as $membre)
                                <option value="{{ $membre->id }}" {{ old('membre_id', $paiement->membre_id) == $membre->id ? 'selected' : '' }}>
                                    {{ $membre->nom }} {{ $membre->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('membre_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="montant" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control @error('montant') is-invalid @enderror" 
                               id="montant" name="montant" value="{{ old('montant', $paiement->montant) }}" required>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_paiement" class="form-label">Date de paiement <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" 
                               id="date_paiement" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement->format('Y-m-d')) }}" required>
                        @error('date_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="mode_paiement" class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                        <select name="mode_paiement" id="mode_paiement" class="form-control @error('mode_paiement') is-invalid @enderror" required>
                            <option value="">Sélectionnez un mode de paiement</option>
                            <option value="especes" {{ old('mode_paiement', $paiement->mode_paiement) == 'especes' ? 'selected' : '' }}>Espèces</option>
                            <option value="virement" {{ old('mode_paiement', $paiement->mode_paiement) == 'virement' ? 'selected' : '' }}>Virement</option>
                            <option value="cheque" {{ old('mode_paiement', $paiement->mode_paiement) == 'cheque' ? 'selected' : '' }}>Chèque</option>
                        </select>
                        @error('mode_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="reference" class="form-label">Référence</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                               id="reference" name="reference" value="{{ old('reference', $paiement->reference) }}" 
                               placeholder="Numéro de chèque, référence de virement, etc.">
                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="commentaire" class="form-label">Commentaire</label>
                    <textarea class="form-control @error('commentaire') is-invalid @enderror" 
                              id="commentaire" name="commentaire" rows="3">{{ old('commentaire', $paiement->commentaire) }}</textarea>
                    @error('commentaire')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser les select2 pour une meilleure expérience utilisateur
        $('#tour_id, #membre_id, #mode_paiement').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    });
</script>
@endpush 
 

@section('title', 'Modifier le Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier le Paiement</h1>
        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('paiements.update', $paiement) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tour_id" class="form-label">Tour <span class="text-danger">*</span></label>
                        <select name="tour_id" id="tour_id" class="form-control @error('tour_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un tour</option>
                            @foreach($tours as $tour)
                                <option value="{{ $tour->id }}" {{ old('tour_id', $paiement->tour_id) == $tour->id ? 'selected' : '' }}>
                                    {{ $tour->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('tour_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="membre_id" class="form-label">Membre <span class="text-danger">*</span></label>
                        <select name="membre_id" id="membre_id" class="form-control @error('membre_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un membre</option>
                            @foreach($membres as $membre)
                                <option value="{{ $membre->id }}" {{ old('membre_id', $paiement->membre_id) == $membre->id ? 'selected' : '' }}>
                                    {{ $membre->nom }} {{ $membre->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('membre_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="montant" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control @error('montant') is-invalid @enderror" 
                               id="montant" name="montant" value="{{ old('montant', $paiement->montant) }}" required>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_paiement" class="form-label">Date de paiement <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" 
                               id="date_paiement" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement->format('Y-m-d')) }}" required>
                        @error('date_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="mode_paiement" class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                        <select name="mode_paiement" id="mode_paiement" class="form-control @error('mode_paiement') is-invalid @enderror" required>
                            <option value="">Sélectionnez un mode de paiement</option>
                            <option value="especes" {{ old('mode_paiement', $paiement->mode_paiement) == 'especes' ? 'selected' : '' }}>Espèces</option>
                            <option value="virement" {{ old('mode_paiement', $paiement->mode_paiement) == 'virement' ? 'selected' : '' }}>Virement</option>
                            <option value="cheque" {{ old('mode_paiement', $paiement->mode_paiement) == 'cheque' ? 'selected' : '' }}>Chèque</option>
                        </select>
                        @error('mode_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="reference" class="form-label">Référence</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                               id="reference" name="reference" value="{{ old('reference', $paiement->reference) }}" 
                               placeholder="Numéro de chèque, référence de virement, etc.">
                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="commentaire" class="form-label">Commentaire</label>
                    <textarea class="form-control @error('commentaire') is-invalid @enderror" 
                              id="commentaire" name="commentaire" rows="3">{{ old('commentaire', $paiement->commentaire) }}</textarea>
                    @error('commentaire')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser les select2 pour une meilleure expérience utilisateur
        $('#tour_id, #membre_id, #mode_paiement').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    });
</script>
@endpush 
 

@section('title', 'Modifier le Paiement')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier le Paiement</h1>
        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left fa-sm"></i> Retour à la liste
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('paiements.update', $paiement) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tour_id" class="form-label">Tour <span class="text-danger">*</span></label>
                        <select name="tour_id" id="tour_id" class="form-control @error('tour_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un tour</option>
                            @foreach($tours as $tour)
                                <option value="{{ $tour->id }}" {{ old('tour_id', $paiement->tour_id) == $tour->id ? 'selected' : '' }}>
                                    {{ $tour->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('tour_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="membre_id" class="form-label">Membre <span class="text-danger">*</span></label>
                        <select name="membre_id" id="membre_id" class="form-control @error('membre_id') is-invalid @enderror" required>
                            <option value="">Sélectionnez un membre</option>
                            @foreach($membres as $membre)
                                <option value="{{ $membre->id }}" {{ old('membre_id', $paiement->membre_id) == $membre->id ? 'selected' : '' }}>
                                    {{ $membre->nom }} {{ $membre->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('membre_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="montant" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control @error('montant') is-invalid @enderror" 
                               id="montant" name="montant" value="{{ old('montant', $paiement->montant) }}" required>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_paiement" class="form-label">Date de paiement <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" 
                               id="date_paiement" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement->format('Y-m-d')) }}" required>
                        @error('date_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="mode_paiement" class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                        <select name="mode_paiement" id="mode_paiement" class="form-control @error('mode_paiement') is-invalid @enderror" required>
                            <option value="">Sélectionnez un mode de paiement</option>
                            <option value="especes" {{ old('mode_paiement', $paiement->mode_paiement) == 'especes' ? 'selected' : '' }}>Espèces</option>
                            <option value="virement" {{ old('mode_paiement', $paiement->mode_paiement) == 'virement' ? 'selected' : '' }}>Virement</option>
                            <option value="cheque" {{ old('mode_paiement', $paiement->mode_paiement) == 'cheque' ? 'selected' : '' }}>Chèque</option>
                        </select>
                        @error('mode_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="reference" class="form-label">Référence</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                               id="reference" name="reference" value="{{ old('reference', $paiement->reference) }}" 
                               placeholder="Numéro de chèque, référence de virement, etc.">
                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="commentaire" class="form-label">Commentaire</label>
                    <textarea class="form-control @error('commentaire') is-invalid @enderror" 
                              id="commentaire" name="commentaire" rows="3">{{ old('commentaire', $paiement->commentaire) }}</textarea>
                    @error('commentaire')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser les select2 pour une meilleure expérience utilisateur
        $('#tour_id, #membre_id, #mode_paiement').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    });
</script>
@endpush 
 