<!-- resources/views/partials/widgets.blade.php -->
<div class="row">
    <!-- Nombre de membres -->
    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
        <div class="dash-widget">
            <span class="dash-widget-bg1"><i class="fa fa-users" aria-hidden="true"></i></span>
            <div class="dash-widget-info text-right">
                <h3>{{ $totalMembers }}</h3>
                <span class="widget-title1">Membres <i class="fa fa-check" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>

    <!-- Montant total des cotisations -->
    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
        <div class="dash-widget">
            <span class="dash-widget-bg2"><i class="fa fa-money"></i></span>
            <div class="dash-widget-info text-right">
                <h3>{{ $totalContributions }} XOF</h3>
                <span class="widget-title2">Cotisations <i class="fa fa-check" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>

    <!-- Nombre de tours de tontine -->
    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
        <div class="dash-widget">
            <span class="dash-widget-bg3"><i class="fa fa-refresh" aria-hidden="true"></i></span>
            <div class="dash-widget-info text-right">
                <h3>{{ $totalTours }}</h3>
                <span class="widget-title3">Tours <i class="fa fa-check" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>

    <!-- Montant total des paiements -->
    <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
        <div class="dash-widget">
            <span class="dash-widget-bg4"><i class="fa fa-credit-card" aria-hidden="true"></i></span>
            <div class="dash-widget-info text-right">
                <h3>{{ $totalPayments }} XOF</h3>
                <span class="widget-title4">Paiements <i class="fa fa-check" aria-hidden="true"></i></span>
            </div>
        </div>
    </div>
</div>