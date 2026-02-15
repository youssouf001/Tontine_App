<!-- resources/views/partials/statistiques.blade.php -->
<div class="row">
    <div class="col-12 col-md-6 col-lg-8 col-xl-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title d-inline-block">Nouveaux Membres</h4>
                <a href="{{ route('members.index') }}" class="btn btn-primary float-right">Voir tout</a>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table mb-0 new-patient-table">
                        <tbody>
                            @foreach($newMembers as $member)
                            <tr>
                                <td>
                                    <img width="28" height="28" class="rounded-circle" src="{{ asset('assets3/img/user.jpg') }}" alt="">
                                    <h2>{{ $member->name }}</h2>
                                </td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone }}</td>
                                <td><button class="btn btn-primary btn-primary-one float-right">Actif</button></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4 col-xl-4">
        <div class="hospital-barchart">
            <h4 class="card-title d-inline-block">Statistiques de la Tontine</h4>
        </div>
        <div class="bar-chart">
            <div class="legend">
                <div class="item">
                    <h4>Cotisations</h4>
                </div>
                <div class="item">
                    <h4>Paiements</h4>
                </div>
                <div class="item text-right">
                    <h4>Tours</h4>
                </div>
            </div>
            <div class="chart clearfix">
                <div class="item">
                    <div class="bar">
                        <span class="percent">16%</span>
                        <div class="item-progress" data-percent="16">
                            <span class="title">Cotisations</span>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="bar">
                        <span class="percent">71%</span>
                        <div class="item-progress" data-percent="71">
                            <span class="title">Paiements</span>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="bar">
                        <span class="percent">82%</span>
                        <div class="item-progress" data-percent="82">
                            <span class="title">Tours</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>