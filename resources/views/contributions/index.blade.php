@extends('layouts.app')

@section('title', 'Gestion des Cotisations')

@section('content')
<div class="container-fluid">
    <!-- En-tête de la page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Cotisations</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('contributions.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nouvelle Cotisation
            </a>
            <a href="{{ route('contributions.pending') }}" class="btn btn-warning">
                <i class="fa fa-clock"></i> Cotisations en Attente
            </a>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row mb-4">
        <!-- Total des cotisations -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Cotisations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalContributions, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cotisations du mois -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Cotisations du Mois</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($monthlyContributions, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cotisations en attente -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Cotisations en Attente</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Taux de participation -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Taux de Participation</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $participationRate }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-chart-pie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('contributions.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nom, prénom ou téléphone">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tous les statuts</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                            Complétées
                        </option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            En attente
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="month" class="form-label">Mois</label>
                    <input type="month" class="form-control" id="month" name="month" 
                           value="{{ request('month') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-search"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau des cotisations -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Cotisations</h6>
            <div class="dropdown">
                <button class="btn btn-link" type="button" id="dropdownMenuButton" data-toggle="dropdown">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#" onclick="exportToExcel()">
                        <i class="fa fa-file-excel"></i> Exporter en Excel
                    </a>
                    <a class="dropdown-item" href="#" onclick="window.print()">
                        <i class="fa fa-print"></i> Imprimer
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="contributionsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Membre</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contributions as $contribution)
                        <tr>
                            <td>{{ $contribution->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($contribution->member->profile_photo)
                                        <img src="{{ asset('storage/' . $contribution->member->profile_photo) }}" 
                                             class="rounded-circle mr-2" width="32" height="32">
                                    @else
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mr-2" 
                                             style="width: 32px; height: 32px;">
                                            {{ strtoupper(substr($contribution->member->first_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ $contribution->member->first_name }} {{ $contribution->member->last_name }}
                                        </div>
                                        <div class="small text-muted">{{ $contribution->member->phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="font-weight-bold">
                                {{ number_format($contribution->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td>
                                @if($contribution->status === 'completed')
                                    <span class="badge badge-success">Complétée</span>
                                @else
                                    <span class="badge badge-warning">En attente</span>
                                @endif
                            </td>
                            <td>{{ $contribution->description ?? '-' }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('contributions.show', $contribution) }}" 
                                       class="btn btn-sm btn-info" title="Voir">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route('contributions.edit', $contribution) }}" 
                                       class="btn btn-sm btn-primary" title="Modifier">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('contributions.destroy', $contribution) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette cotisation ?')"
                                                title="Supprimer">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucune cotisation trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $contributions->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function exportToExcel() {
    // Implémenter l'exportation en Excel
    console.log('Exportation des données en Excel');
}

// Initialisation de DataTables
$(document).ready(function() {
    $('#contributionsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
        },
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]]
    });
});
</script>
@endpush

@push('styles')
<style>
.badge {
    padding: 0.5em 0.75em;
}

.table th {
    background-color: #f8f9fc;
}

.btn-group .btn {
    padding: 0.25rem 0.5rem;
}

@media print {
    .btn, .dropdown, form {
        display: none !important;
    }
    
    .card {
        border: none !important;
    }
    
    .card-header {
        background-color: #fff !important;
    }
}
</style>
@endpush
@endsection 