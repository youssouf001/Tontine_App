@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Nouvelle demande de prêt</h5>
                    <a href="{{ route('member.loans.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('member.loans.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="tour_id">Tontine <span class="text-danger">*</span></label>
                            <select name="tour_id" id="tour_id" class="form-control @error('tour_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez une tontine</option>
                                @foreach($tours as $tour)
                                    <option value="{{ $tour->id }}" {{ old('tour_id') == $tour->id ? 'selected' : '' }}>
                                        {{ $tour->nom }} - {{ number_format($tour->montant, 0, ',', ' ') }} FCFA
                                    </option>
                                @endforeach
                            </select>
                            @error('tour_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="montant">Montant demandé (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('montant') is-invalid @enderror" 
                                   id="montant" name="montant" value="{{ old('montant') }}" required>
                            @error('montant')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="date_remboursement">Date de remboursement <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date_remboursement') is-invalid @enderror" 
                                   id="date_remboursement" name="date_remboursement" 
                                   value="{{ old('date_remboursement') }}" required>
                            @error('date_remboursement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="raison">Raison du prêt <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('raison') is-invalid @enderror" 
                                      id="raison" name="raison" rows="3" required>{{ old('raison') }}</textarea>
                            @error('raison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Soumettre la demande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 