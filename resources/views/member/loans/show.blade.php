@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails du prêt</h3>
                    <div class="card-tools">
                        <a href="{{ route('member.loans.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-money-bill"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Montant du prêt</span>
                                    <span class="info-box-number">{{ number_format($loan->montant, 2) }} FCFA</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Date de remboursement</span>
                                    <span class="info-box-number">{{ $loan->date_remboursement->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-4">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 200px;">Tour</th>
                                    <td>{{ $loan->tour->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Date de la demande</th>
                                    <td>{{ $loan->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Statut</th>
                                    <td>
                                        @if($loan->statut === 'en_attente')
                                            <span class="badge badge-warning">En attente</span>
                                        @elseif($loan->statut === 'approuve')
                                            <span class="badge badge-success">Approuvé</span>
                                        @elseif($loan->statut === 'refuse')
                                            <span class="badge badge-danger">Refusé</span>
                                        @elseif($loan->statut === 'rembourse')
                                            <span class="badge badge-info">Remboursé</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Raison</th>
                                    <td>{{ $loan->raison }}</td>
                                </tr>
                                @if($loan->commentaire)
                                <tr>
                                    <th>Commentaire</th>
                                    <td>{{ $loan->commentaire }}</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 