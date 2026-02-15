@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Mes prêts</h2>
        <a href="{{ route('gerant.prets.create') }}" class="btn btn-success">Nouveau prêt</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Exemple d'affichage de prêts --}}
    @php
        // Exemple de données fictives, à remplacer par $prets venant du contrôleur
        $prets = [
            (object)[
                'id' => 1,
                'montant' => 50000,
                'date_debut' => '2025-05-01',
                'date_fin' => '2025-08-01',
                'statut' => 'en_cours',
            ],
            (object)[
                'id' => 2,
                'montant' => 75000,
                'date_debut' => '2025-01-15',
                'date_fin' => '2025-04-15',
                'statut' => 'termine',
            ],
        ];
    @endphp

    @if(count($prets))
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Montant</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prets as $key => $pret)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ number_format($pret->montant, 0, ',', ' ') }} FCFA</td>
                            <td>{{ \Carbon\Carbon::parse($pret->date_debut)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pret->date_fin)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $pret->statut === 'en_cours' ? 'success' : ($pret->statut === 'termine' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst(str_replace('_', ' ', $pret->statut)) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-info mx-1" title="Voir"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-sm btn-warning mx-1" title="Modifier"><i class="fas fa-edit"></i></a>
                                <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce prêt ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mx-1" type="submit" title="Supprimer"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">Aucun prêt trouvé pour le moment.</div>
    @endif
</div>
@endsection
