@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Mes prêts</h3>
                    <div class="card-tools">
                        <a href="{{ route('member.loans.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nouvelle demande de prêt
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Tour</th>
                                    <th>Montant</th>
                                    <th>Date de remboursement</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loans as $loan)
                                    <tr>
                                        <td>{{ $loan->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $loan->tour->nom }}</td>
                                        <td>{{ number_format($loan->montant, 2) }} FCFA</td>
                                        <td>{{ $loan->date_remboursement->format('d/m/Y') }}</td>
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
                                        <td>
                                            <a href="{{ route('member.loans.show', $loan) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Voir
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Aucun prêt trouvé</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $loans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 