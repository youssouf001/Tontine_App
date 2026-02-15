<!-- resources/views/partials/tableaux.blade.php -->
<div class="row">
    <!-- Tableau des prochains tours de tontine -->
    <div class="col-12 col-md-6 col-lg-8 col-xl-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title d-inline-block">Prochains Tours de Tontine</h4>
                <a href="{{ route('tours.index') }}" class="btn btn-primary float-right">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="d-none">
                            <tr>
                                <th>Membre</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th class="text-right">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($upcomingTours as $tour) 
                            <tr>
                                <td style="min-width: 200px;">
                                    <a class="avatar" href="{{ route('members.show', $tour->member_id) }}">M</a>
                                    <h2><a href="{{ route('members.show', $tour->member_id) }}">{{ $tour->member_name }}</a></h2>
                                </td>
                                <td>
                                    <h5 class="time-title p-0">Montant</h5>
                                    <p>{{ $tour->amount }} XOF</p>
                                </td>
                                <td>
                                    <h5 class="time-title p-0">Date</h5>
                                    <p>{{ $tour->date }}</p>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('tours.show', $tour->id) }}" class="btn btn-outline-primary take-btn">Détails</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des membres récents -->
    <div class="col-12 col-md-6 col-lg-4 col-xl-4">
        <div class="card member-panel">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0">Membres Récents</h4>
            </div>
            <div class="card-body">
                <ul class="contact-list">
                    @foreach($recentMembers as $member)
                    <li>
                        <div class="contact-cont">
                            <div class="float-left user-img m-r-10">
                                <a href="{{ route('members.show', $member->id) }}" title="{{ $member->name }}">
                                    <img src="{{ asset('assets3/img/user.jpg') }}" alt="" class="w-40 rounded-circle">
                                    <span class="status online"></span>
                                </a>
                            </div>
                            <div class="contact-info">
                                <span class="contact-name text-ellipsis">{{ $member->name }}</span>
                                <span class="contact-date">{{ $member->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-footer text-center bg-white">
                <a href="{{ route('members.index') }}" class="text-muted">Voir tous les membres</a>
            </div>
        </div>
    </div>
</div>