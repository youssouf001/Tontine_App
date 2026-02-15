@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Détail du membre</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9">{{ $member->name }}</dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $member->email }}</dd>
                <dt class="col-sm-3">Téléphone</dt>
                <dd class="col-sm-9">{{ $member->phone }}</dd>
                <dt class="col-sm-3">Adresse</dt>
                <dd class="col-sm-9">{{ $member->address }}</dd>
                <dt class="col-sm-3">Statut</dt>
                <dd class="col-sm-9">
                    @if(isset($member->is_active) && $member->is_active)
                        <span class="badge bg-success">Actif</span>
                    @else
                        <span class="badge bg-secondary">Inactif</span>
                    @endif
                </dd>
            </dl>
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection
