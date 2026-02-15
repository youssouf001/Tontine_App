// Toggle sidebar
$(document).ready(function() {
    // Gestion du menu déroulant
    $('.nav-link[data-toggle="collapse"]').on('click', function(e) {
        e.preventDefault();
        const target = $($(this).data('target'));
        $('.collapse.show').not(target).collapse('hide');
        target.collapse('toggle');
    });

    // Gestion du toggle de la sidebar
    $('#sidebarToggle').on('click', function() {
        $('body').toggleClass('sidebar-toggled');
        $('.sidebar').toggleClass('toggled');
        if ($('.sidebar').hasClass('toggled')) {
            $('.sidebar .collapse').collapse('hide');
        }
    });

    // Fermer le menu déroulant lors du redimensionnement
    $(window).resize(function() {
        if ($(window).width() < 768) {
            $('.sidebar .collapse').collapse('hide');
        }
    });

    // Gestion des routes actives
    const currentRoute = window.location.pathname;
    $('.sidebar .nav-link').each(function() {
        const linkRoute = $(this).attr('href');
        if (currentRoute === linkRoute) {
            $(this).addClass('active');
            $(this).closest('.collapse').addClass('show');
            $(this).closest('.nav-item').addClass('active');
        }
    });
}); 