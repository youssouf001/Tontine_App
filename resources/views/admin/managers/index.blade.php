@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Gérants</h1>
        <a href="{{ route('admin.managers.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Ajouter un Gérant
        </a>
    </div>

    <!-- Liste des Gérants -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Gérants</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Tontines gérées</th>
                            <th>Membres gérés</th>
                            <th>Date d'inscription</th>
                            <th>Dernière Connexion</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($managers as $manager)
                        <tr>
                            <td>{{ $manager->name }}</td>
                            <td>{{ $manager->email }}</td>
                            <td>{{ $manager->phone ?? 'Non renseigné' }}</td>
                            <td>{{ $manager->tontines_count ?? ($manager->tontines ? $manager->tontines->count() : 0) }}</td>
                            <td>
                                {{ $manager->tontines ? $manager->tontines->sum(function($t){ return $t->membres ? $t->membres->count() : 0; }) : 0 }}
                            </td>
                            <td>{{ $manager->created_at ? $manager->created_at->format('d/m/Y') : '-' }}</td>
                            <td>{{ $manager->last_login_at ? $manager->last_login_at->format('d/m/Y H:i') : ' ' }}</td>
                            <td>
                                @if($manager->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.managers.show', $manager->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.managers.edit', $manager->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.managers.destroy', $manager->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce gérant ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Aucun gérant trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $managers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
