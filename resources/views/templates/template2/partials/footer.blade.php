<!-- Footer -->
<footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} <a href="#">Gestion Tontine</a>.</strong>
    Tous droits réservés.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.0
    </div>
</footer>

<!-- Modal d'aide -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="helpModalLabel">Centre d'aide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Comment créer une tontine ?</h6>
                            <small class="text-muted">3 min</small>
                        </div>
                        <p class="mb-1">Guide étape par étape pour créer une nouvelle tontine.</p>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Gérer les paiements</h6>
                            <small class="text-muted">5 min</small>
                        </div>
                        <p class="mb-1">Tout savoir sur la gestion des paiements et des cotisations.</p>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Rapports et statistiques</h6>
                            <small class="text-muted">4 min</small>
                        </div>
                        <p class="mb-1">Comprendre les différents rapports et statistiques disponibles.</p>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" class="btn btn-primary">Voir tous les guides</a>
            </div>
        </div>
    </div>
</div>

<style>
.footer {
    padding: 1rem 0;
    background-color: #f8f9fa;
    border-top: 1px solid #e9ecef;
    margin-top: 2rem;
}

.footer a {
    text-decoration: none;
}

.footer a:hover {
    text-decoration: underline;
}

.list-inline-item:not(:last-child) {
    margin-right: 1rem;
}
</style> 