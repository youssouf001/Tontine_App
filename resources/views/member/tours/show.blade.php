@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Tour</h1>
        <a href="{{ route('member.tours.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <!-- Détails du tour -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du tour</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informations générales</h5>
                    <table class="table">
                        <tr>
                            <th>Nom du tour</th>
                            <td>{{ $tour->name }}</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>{{ $tour->date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Gérant</th>
                            <td>{{ $tour->manager->name }}</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                <span class="badge bg-{{ $tour->status_color }}">
                                    {{ $tour->status_text }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Membres du tour</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tour->members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $member->is_active ? 'success' : 'danger' }}">
                                        {{ $member->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($tour->description)
            <div class="row mt-4">
                <div class="col-12">
                    <h5>Description</h5>
                    <p>{{ $tour->description }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection 