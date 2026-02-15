@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Paramètres du Système</h1>
    </div>

    <!-- Cartes de paramètres -->
    <div class="row">
        <!-- Paramètres Généraux -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Paramètres Généraux</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <a href="{{ route('settings.edit') }}" class="text-decoration-none">
                                    <i class="fas fa-cog"></i> Configurer
                                </a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cogs fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Notifications</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <a href="{{ route('settings.notifications') }}" class="text-decoration-none">
                                    <i class="fas fa-bell"></i> Gérer
                                </a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bell fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sauvegarde -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Sauvegarde</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <a href="{{ route('settings.backup') }}" class="text-decoration-none">
                                    <i class="fas fa-database"></i> Configurer
                                </a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-database fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations système -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations Système</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="font-weight-bold">Version du Système</h5>
                            <p>1.0.0</p>

                            <h5 class="font-weight-bold">Environnement</h5>
                            <p>{{ config('app.env') }}</p>

                            <h5 class="font-weight-bold">Dernière Mise à Jour</h5>
                            <p>{{ now()->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="font-weight-bold">Base de Données</h5>
                            <p>{{ config('database.default') }}</p>

                            <h5 class="font-weight-bold">Cache</h5>
                            <p>{{ config('cache.default') }}</p>

                            <h5 class="font-weight-bold">Session</h5>
                            <p>{{ config('session.driver') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 