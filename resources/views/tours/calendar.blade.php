@extends('layouts.app')

@section('title', 'Calendrier des Tours')

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.css' rel='stylesheet' />
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.css' rel='stylesheet' />
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/main.min.css' rel='stylesheet' />
<style>
    .fc { height: 650px; }
    .fc-event { cursor: pointer; }
    .fc-toolbar-title { font-size: 1.2em !important; }
    .fc-button-primary {
        background-color: #4e73df !important;
        border-color: #4e73df !important;
    }
    .fc-button-primary:hover {
        background-color: #2e59d9 !important;
        border-color: #2653d4 !important;
    }
    .fc-button-primary:not(:disabled).fc-button-active, 
    .fc-button-primary:not(:disabled):active {
        background-color: #224abe !important;
        border-color: #1f3d8f !important;
    }
    .fc-daygrid-day-number {
        font-weight: bold;
    }
    .fc-day-today {
        background-color: rgba(78, 115, 223, 0.1) !important;
    }
    .fc-daygrid-event {
        white-space: normal;
        align-items: normal;
    }
    .fc-daygrid-event .fc-event-main {
        padding: 2px 5px;
    }
    .fc-daygrid-event .fc-event-title {
        font-weight: bold;
    }
    .fc-daygrid-event .fc-event-time {
        font-style: italic;
    }
    .fc-daygrid-event .fc-event-description {
        font-size: 0.85em;
    }
    .fc-toolbar-chunk {
        display: flex;
        align-items: center;
    }
    .fc-toolbar-chunk .btn {
        margin-left: 5px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Calendrier des Tours</h1>
        <div>
            <a href="{{ route('tours.index') }}" class="btn btn-secondary">
                <i class="fa fa-list"></i> Liste des Tours
            </a>
            <a href="{{ route('tours.create') }}" class="btn btn-primary ms-2">
                <i class="fa fa-plus"></i> Nouveau Tour
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Calendrier des Tours</h6>
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <span class="badge bg-success">&nbsp;</span> En cours
                </div>
                <div class="me-3">
                    <span class="badge bg-info">&nbsp;</span> Terminé
                </div>
                <div>
                    <span class="badge bg-danger">&nbsp;</span> Annulé
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(isset($error))
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endif

            @if(empty($tours) || count($tours) === 0)
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> Aucun tour n'a été créé pour le moment.
                    <a href="{{ route('tours.create') }}" class="alert-link">Créer un nouveau tour</a>
                </div>
            @endif

            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Modal pour les détails du tour -->
<div class="modal fade" id="tourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tourModalLabel">Détails du Tour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="tourDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" id="viewTourBtn" class="btn btn-primary">Voir les détails</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        // Vérifier si FullCalendar est chargé
        if (typeof FullCalendar === 'undefined') {
            throw new Error('FullCalendar n\'est pas chargé');
        }

        var calendarEl = document.getElementById('calendar');
        if (!calendarEl) {
            throw new Error('L\'élément calendar n\'existe pas');
        }

        var calendar = new FullCalendar.Calendar(calendarEl, {
            themeSystem: 'bootstrap5',
            initialView: 'dayGridMonth',
            locale: 'fr',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,dayGridWeek'
            },
            buttonText: {
                today: 'Aujourd\'hui',
                month: 'Mois',
                week: 'Semaine'
            },
            events: @json($tours ?? []),
            eventClick: function(info) {
                var tour = info.event;
                var modal = new bootstrap.Modal(document.getElementById('tourModal'));
                
                // Construire le contenu du modal
                var content = `
                    <div class="tour-details">
                        <h4>${tour.title}</h4>
                        <p><strong>Date de début:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Date de fin:</strong> ${new Date(tour.end).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Statut:</strong> ${tour.extendedProps.statut || 'Non défini'}</p>
                        <p><strong>Montant:</strong> ${tour.extendedProps.montant || '0'} FCFA</p>
                        <p><strong>Participants:</strong> ${tour.extendedProps.participants || '0'}</p>
                        <p><strong>Créé par:</strong> ${tour.extendedProps.createur || 'Non spécifié'}</p>
                    </div>
                `;
                
                document.getElementById('tourDetails').innerHTML = content;
                document.getElementById('viewTourBtn').href = `/tours/${tour.id}`;
                modal.show();
            },
            eventDidMount: function(info) {
                // Ajouter des tooltips aux événements
                new bootstrap.Tooltip(info.el, {
                    title: `${info.event.title}\nDu ${new Date(info.event.start).toLocaleDateString('fr-FR')} au ${new Date(info.event.end).toLocaleDateString('fr-FR')}`,
                    placement: 'top',
                    trigger: 'hover',
                    container: 'body'
                });
            }
        });

        calendar.render();
    } catch (error) {
        console.error('Erreur lors de l\'initialisation du calendrier:', error);
        document.getElementById('calendar').innerHTML = `
            <div class="alert alert-danger">
                <strong>Erreur:</strong> Impossible de charger le calendrier. 
                <br>Message: ${error.message}
                <br>Veuillez rafraîchir la page ou contacter l'administrateur.
            </div>
        `;
    }
});
</script>
@endpush 
@push('styles')
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.css' rel='stylesheet' />
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.css' rel='stylesheet' />
@endpush

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/main.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si FullCalendar est chargé
    if (typeof FullCalendar === 'undefined') {
        console.error('FullCalendar n\'est pas chargé');
        document.getElementById('calendar').innerHTML = '<div class="alert alert-danger">Erreur de chargement du calendrier. Veuillez rafraîchir la page.</div>';
        return;
    }

    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },
        events: @json($tours),
        eventClick: function(info) {
            var tour = info.event;
            var modal = new bootstrap.Modal(document.getElementById('tourModal'));
            
            // Construire le contenu du modal
            var content = `
                <div class="tour-details">
                    <h4>${tour.title}</h4>
                    <p><strong>Date:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                    <p><strong>Statut:</strong> ${tour.extendedProps.status}</p>
                    <p><strong>Montant:</strong> ${tour.extendedProps.amount} FCFA</p>
                    <p><strong>Participants:</strong> ${tour.extendedProps.participants_count}</p>
                </div>
            `;
            
            document.getElementById('tourDetails').innerHTML = content;
            modal.show();
        },
        eventDidMount: function(info) {
            // Ajouter des tooltips aux événements
            new bootstrap.Tooltip(info.el, {
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        }
    });

    calendar.render();
});
</script>
@endpush 
                    <i class="fa fa-info-circle"></i> Aucun tour n'a été créé pour le moment.
                    <a href="{{ route('tours.create') }}" class="alert-link">Créer un nouveau tour</a>
                </div>
            @endif

            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Modal pour les détails du tour -->
<div class="modal fade" id="tourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tourModalLabel">Détails du Tour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="tourDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" id="viewTourBtn" class="btn btn-primary">Voir les détails</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        // Vérifier si FullCalendar est chargé
        if (typeof FullCalendar === 'undefined') {
            throw new Error('FullCalendar n\'est pas chargé');
        }

        var calendarEl = document.getElementById('calendar');
        if (!calendarEl) {
            throw new Error('L\'élément calendar n\'existe pas');
        }

        var calendar = new FullCalendar.Calendar(calendarEl, {
            themeSystem: 'bootstrap5',
            initialView: 'dayGridMonth',
            locale: 'fr',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,dayGridWeek'
            },
            buttonText: {
                today: 'Aujourd\'hui',
                month: 'Mois',
                week: 'Semaine'
            },
            events: @json($tours ?? []),
            eventClick: function(info) {
                var tour = info.event;
                var modal = new bootstrap.Modal(document.getElementById('tourModal'));
                
                // Construire le contenu du modal
                var content = `
                    <div class="tour-details">
                        <h4>${tour.title}</h4>
                        <p><strong>Date de début:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Date de fin:</strong> ${new Date(tour.end).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Statut:</strong> ${tour.extendedProps.statut || 'Non défini'}</p>
                        <p><strong>Montant:</strong> ${tour.extendedProps.montant || '0'} FCFA</p>
                        <p><strong>Participants:</strong> ${tour.extendedProps.participants || '0'}</p>
                        <p><strong>Créé par:</strong> ${tour.extendedProps.createur || 'Non spécifié'}</p>
                    </div>
                `;
                
                document.getElementById('tourDetails').innerHTML = content;
                document.getElementById('viewTourBtn').href = `/tours/${tour.id}`;
                modal.show();
            },
            eventDidMount: function(info) {
                // Ajouter des tooltips aux événements
                new bootstrap.Tooltip(info.el, {
                    title: `${info.event.title}\nDu ${new Date(info.event.start).toLocaleDateString('fr-FR')} au ${new Date(info.event.end).toLocaleDateString('fr-FR')}`,
                    placement: 'top',
                    trigger: 'hover',
                    container: 'body'
                });
            }
        });

        calendar.render();
    } catch (error) {
        console.error('Erreur lors de l\'initialisation du calendrier:', error);
        document.getElementById('calendar').innerHTML = `
            <div class="alert alert-danger">
                <strong>Erreur:</strong> Impossible de charger le calendrier. 
                <br>Message: ${error.message}
                <br>Veuillez rafraîchir la page ou contacter l'administrateur.
            </div>
        `;
    }
});
</script>
@endpush 
@push('styles')
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.css' rel='stylesheet' />
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.css' rel='stylesheet' />
@endpush

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/main.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si FullCalendar est chargé
    if (typeof FullCalendar === 'undefined') {
        console.error('FullCalendar n\'est pas chargé');
        document.getElementById('calendar').innerHTML = '<div class="alert alert-danger">Erreur de chargement du calendrier. Veuillez rafraîchir la page.</div>';
        return;
    }

    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },
        events: @json($tours),
        eventClick: function(info) {
            var tour = info.event;
            var modal = new bootstrap.Modal(document.getElementById('tourModal'));
            
            // Construire le contenu du modal
            var content = `
                <div class="tour-details">
                    <h4>${tour.title}</h4>
                    <p><strong>Date:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                    <p><strong>Statut:</strong> ${tour.extendedProps.status}</p>
                    <p><strong>Montant:</strong> ${tour.extendedProps.amount} FCFA</p>
                    <p><strong>Participants:</strong> ${tour.extendedProps.participants_count}</p>
                </div>
            `;
            
            document.getElementById('tourDetails').innerHTML = content;
            modal.show();
        },
        eventDidMount: function(info) {
            // Ajouter des tooltips aux événements
            new bootstrap.Tooltip(info.el, {
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        }
    });

    calendar.render();
});
</script>
@endpush 
                    <i class="fa fa-info-circle"></i> Aucun tour n'a été créé pour le moment.
                    <a href="{{ route('tours.create') }}" class="alert-link">Créer un nouveau tour</a>
                </div>
            @endif

            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Modal pour les détails du tour -->
<div class="modal fade" id="tourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tourModalLabel">Détails du Tour</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="tourDetails"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" id="viewTourBtn" class="btn btn-primary">Voir les détails</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        // Vérifier si FullCalendar est chargé
        if (typeof FullCalendar === 'undefined') {
            throw new Error('FullCalendar n\'est pas chargé');
        }

        var calendarEl = document.getElementById('calendar');
        if (!calendarEl) {
            throw new Error('L\'élément calendar n\'existe pas');
        }

        var calendar = new FullCalendar.Calendar(calendarEl, {
            themeSystem: 'bootstrap5',
            initialView: 'dayGridMonth',
            locale: 'fr',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,dayGridWeek'
            },
            buttonText: {
                today: 'Aujourd\'hui',
                month: 'Mois',
                week: 'Semaine'
            },
            events: @json($tours ?? []),
            eventClick: function(info) {
                var tour = info.event;
                var modal = new bootstrap.Modal(document.getElementById('tourModal'));
                
                // Construire le contenu du modal
                var content = `
                    <div class="tour-details">
                        <h4>${tour.title}</h4>
                        <p><strong>Date de début:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Date de fin:</strong> ${new Date(tour.end).toLocaleDateString('fr-FR')}</p>
                        <p><strong>Statut:</strong> ${tour.extendedProps.statut || 'Non défini'}</p>
                        <p><strong>Montant:</strong> ${tour.extendedProps.montant || '0'} FCFA</p>
                        <p><strong>Participants:</strong> ${tour.extendedProps.participants || '0'}</p>
                        <p><strong>Créé par:</strong> ${tour.extendedProps.createur || 'Non spécifié'}</p>
                    </div>
                `;
                
                document.getElementById('tourDetails').innerHTML = content;
                document.getElementById('viewTourBtn').href = `/tours/${tour.id}`;
                modal.show();
            },
            eventDidMount: function(info) {
                // Ajouter des tooltips aux événements
                new bootstrap.Tooltip(info.el, {
                    title: `${info.event.title}\nDu ${new Date(info.event.start).toLocaleDateString('fr-FR')} au ${new Date(info.event.end).toLocaleDateString('fr-FR')}`,
                    placement: 'top',
                    trigger: 'hover',
                    container: 'body'
                });
            }
        });

        calendar.render();
    } catch (error) {
        console.error('Erreur lors de l\'initialisation du calendrier:', error);
        document.getElementById('calendar').innerHTML = `
            <div class="alert alert-danger">
                <strong>Erreur:</strong> Impossible de charger le calendrier. 
                <br>Message: ${error.message}
                <br>Veuillez rafraîchir la page ou contacter l'administrateur.
            </div>
        `;
    }
});
</script>
@endpush 
@push('styles')
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.css' rel='stylesheet' />
<link href='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.css' rel='stylesheet' />
@endpush

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/main.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si FullCalendar est chargé
    if (typeof FullCalendar === 'undefined') {
        console.error('FullCalendar n\'est pas chargé');
        document.getElementById('calendar').innerHTML = '<div class="alert alert-danger">Erreur de chargement du calendrier. Veuillez rafraîchir la page.</div>';
        return;
    }

    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },
        events: @json($tours),
        eventClick: function(info) {
            var tour = info.event;
            var modal = new bootstrap.Modal(document.getElementById('tourModal'));
            
            // Construire le contenu du modal
            var content = `
                <div class="tour-details">
                    <h4>${tour.title}</h4>
                    <p><strong>Date:</strong> ${new Date(tour.start).toLocaleDateString('fr-FR')}</p>
                    <p><strong>Statut:</strong> ${tour.extendedProps.status}</p>
                    <p><strong>Montant:</strong> ${tour.extendedProps.amount} FCFA</p>
                    <p><strong>Participants:</strong> ${tour.extendedProps.participants_count}</p>
                </div>
            `;
            
            document.getElementById('tourDetails').innerHTML = content;
            modal.show();
        },
        eventDidMount: function(info) {
            // Ajouter des tooltips aux événements
            new bootstrap.Tooltip(info.el, {
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        }
    });

    calendar.render();
});
</script>
@endpush 