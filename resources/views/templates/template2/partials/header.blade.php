<div class="header">
    <div class="header-left">
        <a href="{{ route('dashboard') }}" class="logo">
            <img src="{{ asset('assets3/img/logo2.jpeg') }}" width="35" height="35" alt="">
            <span>Gestion Tontine</span>
        </a>
    </div>
    <a id="toggle_btn" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
    <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fa fa-bars"></i></a>
    <ul class="nav user-menu float-right">
        <!-- Notifications -->
        <li class="nav-item dropdown d-none d-sm-block">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                <i class="fa fa-bell-o"></i>
                <span class="badge badge-pill bg-danger float-right">3</span>
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span>Notifications</span>
                </div>
                <div class="drop-scroll">
                    <ul class="notification-list">
                        <li class="notification-message">
                            <a href="#">
                                <div class="media">
                                    <span class="avatar">
                                        <img alt="User" src="{{ asset('assets3/img/user.jpg') }}" class="img-fluid">
                                    </span>
                                    <div class="media-body">
                                        <p class="noti-details">
                                            <span class="noti-title">Nouveau membre</span> a rejoint la tontine.
                                        </p>
                                        <p class="noti-time">
                                            <span class="notification-time">4 mins ago</span>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <!-- Ajoutez d'autres notifications ici -->
                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="#">Voir toutes les notifications</a>
                </div>
            </div>
        </li>

        <!-- Messages (optionnel) -->
        <li class="nav-item dropdown d-none d-sm-block">
            <a href="javascript:void(0);" id="open_msg_box" class="hasnotifications nav-link">
                <i class="fa fa-comment-o"></i>
                <span class="badge badge-pill bg-danger float-right">8</span>
            </a>
        </li>

       <!-- Profil utilisateur -->
        <li class="nav-item dropdown has-arrow">
            <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">
                <span class="user-img">
                    <img class="rounded-circle" src="{{ asset('assets3/img/user.jpg') }}" width="24" alt="Admin">
                    <span class="status online"></span>
                </span>
                @if (Auth::check())
                <span>{{ Auth::user()->name }}</span>
                @else
                <span>Invité</span>
                @endif

            </a>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('profile.show') }}">Mon Profil</a>
                <a class="dropdown-item" href="{{ route('profile.edit') }}">Modifier Profil</a>
                <a class="dropdown-item" href="{{ route('settings.index') }}">Paramètres</a>
                
                <!-- Déconnexion -->
                <a class="dropdown-item" href="{{ route('logout') }}" 
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Déconnexion
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </li>


    </ul>

    <!-- Menu mobile -->
    <div class="dropdown mobile-user-menu float-right">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-ellipsis-v"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
        <a class="dropdown-item" href="{{ route('profile.show') }}">Mon Profil</a>
        <a class="dropdown-item" href="{{ route('profile.edit') }}">Modifier Profil</a>
        <a class="dropdown-item" href="{{ route('settings.index') }}">Paramètres</a>
        <a class="dropdown-item" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Déconnexion
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        </div>
    </div>
</div>