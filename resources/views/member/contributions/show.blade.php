@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails de la Cotisation</h1>
        <a href="{{ route('member.contributions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <!-- Détails de la cotisation -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations de la cotisation</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informations générales</h5>
                    <table class="table">
                        <tr>
                            <th>Date de cotisation</th>
                            <td>{{ $contribution->created_at->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Montant</th>
                            <td>{{ number_format($contribution->amount, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Statut</th>
                            <td>
                                <span class="badge bg-{{ $contribution->status_color }}">
                                    {{ $contribution->status_text }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($contribution->description)
            <div class="row mt-4">
                <div class="col-12">
                    <h5>Description</h5>
                    <p>{{ $contribution->description }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection 