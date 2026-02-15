<!-- resources/views/partials/graphiques.blade.php -->
<div class="row">
    <!-- Graphique des cotisations -->
    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="chart-title">
                    <h4>Cotisations Totales</h4>
                    <span class="float-right"><i class="fa fa-caret-up" aria-hidden="true"></i> 15% Plus qu'hier</span>
                </div>
                <canvas id="linegraph"></canvas>
            </div>
        </div>
    </div>

    <!-- Graphique des paiements -->
    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="chart-title">
                    <h4>Paiements</h4>
                    <div class="float-right">
                        <ul class="chat-user-total">
                            <li><i class="fa fa-circle current-users" aria-hidden="true"></i>Complets</li>
                            <li><i class="fa fa-circle old-users" aria-hidden="true"></i> En attente</li>
                        </ul>
                    </div>
                </div>
                <canvas id="bargraph"></canvas>
            </div>
        </div>
    </div>
</div>