@php $isMember = auth()->user()->member ?? null; @endphp

{{-- Bouton pour demander à rejoindre une tontine (pour un membre) --}}
@if($isMember && !$tontine->membres->contains($isMember->id))
    <form action="{{ route('tontines.demanderAdhesion', $tontine->id) }}" method="POST" style="display:inline-block">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">Demander à rejoindre</button>
    </form>
@endif

{{-- Pour le gérant : valider/refuser les membres en attente --}}
@if(auth()->user()->hasRole('gerant'))
    <h5>Membres en attente</h5>
    <ul>
        @foreach($tontine->membres()->wherePivot('statut', 'en_attente')->get() as $membre)
            <li>
                {{ $membre->full_name ?? $membre->name }}
                <form action="{{ route('tontines.validerMembre', [$tontine->id, $membre->id]) }}" method="POST" style="display:inline-block">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Valider</button>
                </form>
                <form action="{{ route('tontines.refuserMembre', [$tontine->id, $membre->id]) }}" method="POST" style="display:inline-block">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif
