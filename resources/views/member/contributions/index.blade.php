@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mes Cotisations</h1>
    </div>

    <!-- Liste des cotisations -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Historique des cotisations</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contributions as $contribution)
                        <tr>
                            <td>{{ $contribution->created_at->format('d/m/Y') }}</td>
                            <td>{{ number_format($contribution->amount, 2) }} FCFA</td>
                            <td>
                                <span class="badge bg-{{ $contribution->status_color }}">
                                    {{ $contribution->status_text }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('member.contributions.show', $contribution) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Détails
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Aucune cotisation trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $contributions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 