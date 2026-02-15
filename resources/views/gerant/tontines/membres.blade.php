@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Membres validés de la tontine : <strong>{{ $tontine->nom }}</strong></h2>
    <a href="{{ route('gerant.tontines.index') }}" class="btn btn-secondary mb-3">&larr; Retour à mes tontines</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($membres->count())
        <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date d’adhésion</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membres as $key => $membre)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $membre->full_name ?? ($membre->first_name . ' ' . $membre->last_name) }}</td>
                        <td>{{ $membre->email }}</td>
                        <td>{{ $membre->pivot->date_adhesion ? \Carbon\Carbon::parse($membre->pivot->date_adhesion)->format('d/m/Y') : '' }}</td>
                        <td class="text-center">
                            <!-- Action voir détails -->
                            <a href="#" class="btn btn-info btn-sm" title="Voir détails" disabled>Voir</a>
                            <!-- Action exclure (à implémenter) -->
                            <form action="#" method="POST" class="d-inline ms-2" onsubmit="return confirm('Exclure ce membre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" disabled>Exclure</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <div class="alert alert-info">Aucun membre validé pour cette tontine.</div>
    @endif
</div>
@endsection
