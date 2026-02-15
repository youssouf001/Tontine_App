@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Tour : {{ $tour->nom }}</h1>
        <a href="{{ route('gerant.tours.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste des tours
        </a>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Montant total attendu
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($montant_total, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Montant déjà payé
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($montant_paye, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Montant restant
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($montant_restant, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $tousPayes = collect($participants)->every(function($p) {
            return $p['paiement'] && $p['paiement']->statut === 'valide';
        });
    @endphp

    @if($tousPayes)
        <form action="{{ route('gerant.tours.tirage', $tour->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary mb-3">
                Faire un tirage
            </button>
        </form>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Statut paiement</th>
                <th>Montant payé</th>
            </tr>
        </thead>
        <tbody>
            @foreach($participants as $p)
                <tr>
                    <td>{{ $p['user']->name }}</td>
                    <td>{{ $p['user']->email }}</td>
                    <td>
                        @if($p['paiement'])
                            @if($p['paiement']->statut === 'valide')
                                <span class="text-xs font-weight-bold text-success text-uppercase mb-1">Payé</span>
                            @elseif($p['paiement']->statut === 'en_attente')
                                <span class="text-xs font-weight-bold text-warning text-uppercase mb-1">En attente</span>
                            @elseif($p['paiement']->statut === 'rejete')
                                <span class="text-xs font-weight-bold text-danger text-uppercase mb-1">Refusé</span>
                            @else
                                <span class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Inconnu</span>
                            @endif
                        @else
                            <span class="text-xs font-weight-bold text-danger text-uppercase mb-1">Non payé</span>
                        @endif
                    </td>
                    <td>
                        {{ $p['paiement'] ? number_format($p['paiement']->montant, 0, ',', ' ') : '0' }} FCFA
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection