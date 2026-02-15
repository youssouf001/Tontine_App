@extends('layouts.app')

@section('title', 'Gestion des Gérants')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Gestion des Gérants</h5>
                <a href="{{ route('admin.managers.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Ajouter un gérant
                </a>
            </div>
            @php
    $filteredManagers = $managers->filter(function($m) {
        return !$m->hasRole('admin');
    });
    foreach ($filteredManagers as $m) {
        $m->members_count = $m->tontines->sum(function($tontine) {
            return $tontine->membres->where('pivot.statut', 'valide')->count();
        });
    }
@endphp

            <div class="card-body">
                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">Total Gérants</h6>
                                        <h3 class="mb-0">{{ $managers->total() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-user-check fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">Gérants Actifs</h6>
                                        <h3 class="mb-0">{{ $managers->where('is_active', true)->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users-cog fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">Membres Gérés</h6>
                                        <h3 class="mb-0">{{ \App\Models\Member::count() }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-chart-line fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">Performance Moyenne</h6>
                                        <h3 class="mb-0">85%</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form action="{{ route('admin.managers.index') }}" method="GET" class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control" placeholder="Rechercher un gérant...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif
                                    </option>
                                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                        Inactif</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary w-100">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Liste des gérants élargie en une seule ligne -->
                <div class="card">
                    <div class="card-body px-0">
                        <div class="table-responsive" style="overflow-x: auto;">
                            <table class="table table-hover table-bordered align-middle w-100"
                                style="min-width: 1600px; white-space: nowrap;">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 200px;">Gérant</th>
                                        <th style="min-width: 200px;">Contact</th>
                                        <th style="min-width: 160px;">Membres Gérés</th>
                                        <th style="min-width: 160px;">Adresse</th>
                                        <th style="min-width: 140px;">Statut</th>
                                        <th style="min-width: 200px;">Date de création</th>
                                        <th style="min-width: 200px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($filteredManagers as $manager)
                                        <tr>
                                            <td>
                                                <div class="d-inline-flex align-items-center" style="white-space: nowrap;">
                                                    <div>
                                                        <div class="fw-bold fs-5">{{ $manager->name }}</div>
                                                        <div class="small text-muted">{{ $manager->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-semibold fs-6">{{ $manager->phone }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold fs-4">{{ $manager->members_count }}</span>
                                            </td>
                                            <td>
                                                <span class="small text-muted ms-2">{{ $manager->address }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $manager->is_active ? 'bg-success' : 'bg-danger' }} fs-5">
                                                    {{ $manager->is_active ? 'Actif' : 'Inactif' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="big">{{ $manager->created_at ? $manager->created_at->format('d/m/Y') : '-' }}</span>
                                            </td>
                                            <td>
                                                <div class="d-inline-flex justify-content-end gap-2 flex-nowrap">
                                                    <a href="{{ route('admin.managers.performance', $manager) }}"
                                                        class="btn btn-sm btn-info" title="Performance">
                                                        <i class="fas fa-chart-line"></i>
                                                    </a>
                                                    <a href="{{ route('admin.managers.edit', $manager) }}"
                                                        class="btn btn-sm btn-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.managers.assign', $manager) }}"
                                                        class="btn btn-sm btn-warning" title="Assigner un rôle">
                                                        <i class="fas fa-user-tag"></i>
                                                    </a>
                                                    @if ($manager->id !== auth()->id())
                                                        <form action="{{ route('admin.managers.destroy', $manager) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="Supprimer"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce gérant ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        {{-- <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <pre>{{ print_r($manager, true) }}</pre>
                                            </td>
                                        </tr> --}}
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="fas fa-users fa-3x text-muted mb-2"></i>
                                                    <p class="text-muted mb-0">Aucun gérant trouvé</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $managers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
