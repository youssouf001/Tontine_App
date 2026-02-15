<x-app-layout>

    <x-slot name="content1">
 
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Modifier Membre</h4>
        </div>
        
        <div class="card-body">
            <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="avatar-upload">
                            <div class="avatar-preview mb-2">
                                <div id="imagePreview" style="background-image: url('{{ $member->photo_url ?? asset('images/default-avatar.png') }}');">
                                </div>
                            </div>
                            <input type="file" id="photo" name="photo" accept="image/*" class="d-none">
                            <label for="photo" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-camera"></i> Changer la photo
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="first_name">Prénom *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="{{ old('first_name', $member->first_name) }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="last_name">Nom *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="{{ old('last_name', $member->last_name) }}" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="phone">Téléphone *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', $member->phone) }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email', $member->email) }}">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Adresse</label>
                            <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $member->address) }}</textarea>
                        </div>
                        
                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   {{ $member->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Membre actif</label>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('members.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



    </x-slot>

</x-app-layout>