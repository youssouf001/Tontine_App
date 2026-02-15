@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Détails du Gérant</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.managers.index') }}">Gérants</a></li>
                        <li class="breadcrumb-item active">Détails</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Informations du Gérant</h3>
                            <div class="card-tools">
                                <a href="{{ route('admin.managers.index') }}" class="btn btn-default btn-sm">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center mb-4">
                                        <img src="{{ $manager->photo_url }}" alt="{{ $manager->name }}"
                                             class="img-circle img-fluid" style="max-width: 150px;">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th style="width: 200px;">Nom</th>
                                            <td>{{ $manager->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $manager->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Téléphone</th>
                                            <td>{{ $manager->phone ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Adresse</th>
                                            <td>{{ $manager->address ?? 'Non renseignée' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Rôle</th>
                                            <td>{{ ucfirst($manager->role) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date d'inscription</th>
                                            <td>{{ $manager->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dernière connexion</th>
                                            <td>{{ $manager->last_login_at ? $manager->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Statut</th>
                                            <td>
                                                <span class="badge badge-{{ $manager->is_active ? 'success' : 'danger' }}">
                                                    {{ $manager->is_active ? 'Actif' : 'Inactif' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Statistiques -->
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-handshake"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Tontines gérées</span>
                                            <span class="info-box-number">{{ $manager->tontines()->count() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Membres gérés</span>
                                            <span class="info-box-number">{{ $manager->tontines ? $manager->tontines->sum(function($t){ return $t->membres ? $t->membres->count() : 0; }) : 0 }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-money-bill"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total des paiements</span>
                                            <span class="info-box-number">{{ number_format($manager->tontines()->withSum('payments', 'amount')->get()->sum('payments_sum_amount'), 0, ',', ' ') }} FCFA</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Paiements en retard</span>
                                            <span class="info-box-number">{{ $manager->tontines()->whereHas('payments', function($q) { $q->where('due_date', '<', now())->where('status', '!=', 'paid'); })->count() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.managers.performance', $manager) }}" class="btn btn-info">
                                            <i class="fas fa-chart-line"></i> Performance
                                        </a>
                                        <a href="{{ route('admin.managers.edit', $manager) }}" class="btn btn-primary">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <a href="{{ route('admin.managers.assign', $manager) }}" class="btn btn-warning">
                                            <i class="fas fa-user-tag"></i> Assigner un rôle
                                        </a>
                                        <form action="{{ route('admin.managers.destroy', $manager) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce gérant ?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
