@extends('layouts.app')

@section('title', 'Liste des Paiements')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des Paiements</h1>
        <a href="{{ route('member.paiements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus fa-sm"></i> Nouveau Paiement
        </a>
    </div>

    {{-- Cartes de résumé --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Total payé</h6>
                        <h3 class="mb-0">
                            {{ number_format($paiements->where('statut', 'valide')->sum('montant'), 0, ',', ' ') }} XOF
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-hourglass-half fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">En attente</h6>
                        <h3 class="mb-0">
                            {{ $paiements->where('statut', 'en_attente')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger shadow">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-times-circle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-0">Rejetés</h6>
                        <h3 class="mb-0">
                            {{ $paiements->where('statut', 'rejeté')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($paiementsEnAttente > 0)
        <div class="alert alert-warning">
            Vous avez {{ $paiementsEnAttente }} paiement(s) en attente pour un ou plusieurs tours. Merci de régulariser votre situation !
        </div>
    @endif

    @if($paiementsEnAttenteList->count() > 0)
        <div class="alert alert-warning">
            @foreach($paiementsEnAttenteList as $paiement)
                Vous devez effectuer un paiement pour le tour <strong>{{ $paiement->tour->nom }}</strong> (montant : {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA)<br>
            @endforeach
        </div>
    @endif

    @if(!session('success') && $toursAPayer->count() > 0)
        <div class="alert alert-warning">
            @foreach($toursAPayer as $tour)
                Vous devez effectuer un paiement pour le tour <strong>{{ $tour->nom }}</strong> (du {{ $tour->date_debut->format('d/m/Y') }} au {{ $tour->date_fin->format('d/m/Y') }})<br>
            @endforeach
        </div>
    @endif

    @if(!session('success') && $toursRelance->count() > 0)
        <div class="alert alert-danger">
            <strong>Attention !</strong><br>
            @foreach($toursRelance as $tour)
                Le paiement pour le tour <strong>{{ $tour->nom }}</strong> doit être effectué avant le {{ $tour->date_fin->format('d/m/Y') }}.<br>
            @endforeach
            Merci de régulariser rapidement votre situation.
        </div>
    @endif

    <!-- Liste des paiements -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Paiements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle fs-5" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Tour</th>
                            <th>Montant</th>
                            <th>Mode de paiement</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paiements as $paiement)
                            <tr>
                                <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                                <td>{{ $paiement->tour->nom }}</td>
                                <td class="text-right">{{ number_format($paiement->montant, 2, ',', ' ') }} FCFA</td>
                                <td>{{ $paiement->mode_paiement_text }}</td>
                                <td>
                                    @if($paiement->statut == 'valide')
                                        <span class="badge bg-success">Payé</span>
                                    @elseif($paiement->statut == 'en_attente')
                                        <span class="badge bg-warning text-dark">À payer</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($paiement->statut) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('member.paiements.show', $paiement) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Aucun paiement trouvé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $paiements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
        }
    });
});
</script>
@endpush
    {{-- <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('member.paiements.index') }}" method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label for="tour">Tour</label>
                    <select name="tour" id="tour" class="form-control">
                        <option value="">Tous les tours</option>
                        @foreach($tours ?? [] as $tour)
                            <option value="{{ $tour->id }}" {{ request('tour') == $tour->id ? 'selected' : '' }}>
                                {{ $tour->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="membre">Membre</label>
                    <select name="membre" id="membre" class="form-control">
                        <option value="">Tous les membres</option>
                        @foreach($membres ?? [] as $membre)
                            <option value="{{ $membre->id }}" {{ request('membre') == $membre->id ? 'selected' : '' }}>
                                {{ $membre->nom }} {{ $membre->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="date_debut">Date début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="date_fin">Date fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search fa-sm"></i> Filtrer
                    </button>
                    <a href="{{ route('member.paiements.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo fa-sm"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div> --}}