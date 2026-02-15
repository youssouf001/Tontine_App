<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="{{ auth()->user()->hasRole('admin') ? route('admin.dashboard') : (auth()->user()->hasRole('gerant') ? route('gerant.dashboard') : route('member.dashboard')) }}"
            class="sidebar-brand">
            <i class="fas fa-handshake"></i>
            <span>Gestion Tontine</span>
        </a>
    </div>

    <div class="sidebar-content">
        <nav class="sidebar-nav">
            <!-- Menu pour l'administrateur -->

            @if (auth()->user()->hasRole('admin'))
                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Tableau de bord</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Gestion des Utilisateurs</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.managers.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.managers.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-users-cog"></i>
                                <span>Gérants</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.members.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-users"></i>
                                <span>Membres</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Gestion des Tontines</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.tontines.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.tontines.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-handshake"></i>
                                <span>Tontines</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.sessions.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Sessions</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.tours.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-sync-alt"></i>
                                <span>Tours</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Rapports & Statistiques</h6>
                    <ul class="sidebar-nav-items">
                        <li
                            class="sidebar-nav-item {{ request()->routeIs('admin.reports.transactions') ? 'active' : '' }}">
                            <a href="{{ route('admin.reports.transactions') }}" class="sidebar-nav-link">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Transactions</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('admin.reports.loans') ? 'active' : '' }}">
                            <a href="{{ route('admin.reports.loans') }}" class="sidebar-nav-link">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Prêts</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Menu pour le gérant -->
            @elseif(auth()->user()->hasRole('gerant'))
                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Tableau de bord</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('gerant.dashboard') }}" class="sidebar-nav-link">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Gestion des Tontines</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.tontines.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.tontines.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-handshake"></i>
                                <span>Mes tontines</span>
                                @if(isset($demandesAdhesionEnAttente) && $demandesAdhesionEnAttente > 0)
                                    <span class="ml-auto" style="display: inline-flex; align-items: center;">
                                        <span style="height: 8px; width: 8px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>
                                        <span>{{ $demandesAdhesionEnAttente }}</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.sessions.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.sessions.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Sessions</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.tours.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.tours.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-sync-alt"></i>
                                <span>Tours</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.paiements.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.paiements.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Paiements</span>
                                @if(isset($paiementsEnAttenteGerant) && $paiementsEnAttenteGerant > 0)
                                    <span class="ml-auto" style="display: inline-flex; align-items: center;">
                                        <span style="height: 8px; width: 8px; background-color: #ffc107; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>
                                        <span>{{ $paiementsEnAttenteGerant }}</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Gestion Financière</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.prets.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.prets.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-hand-holding-usd"></i>
                                <span>Prêts</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('gerant.members.*') ? 'active' : '' }}">
                            <a href="{{ route('gerant.members.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-users"></i>
                                <span>Membres</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Menu pour le membre -->
            @else
                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Tableau de bord</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('member.dashboard') }}" class="sidebar-nav-link">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Mes activités</h6>
                    <ul class="sidebar-nav-items">
                        <li class="sidebar-nav-item {{ request()->routeIs('member.tontines.*') ? 'active' : '' }}">
                            <a href="{{ route('member.tontines.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-handshake"></i>
                                <span>Mes tontines</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('member.paiements.*') ? 'active' : '' }}">
                            <a href="{{ route('member.paiements.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Mes paiements</span>
                                @if(isset($paiementsEnAttenteSidebar) && $paiementsEnAttenteSidebar > 0)
                                    <span style="display:inline-block;width:10px;height:10px;background:#dc3545;border-radius:50%;margin-left:8px;"></span>
                                @endif
                            </a>
                        </li>
                        <li
                            class="sidebar-nav-item {{ request()->routeIs('member.contributions.*') ? 'active' : '' }}">
                            <a href="{{ route('member.contributions.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-coins"></i>
                                <span>Mes cotisations</span>
                            </a>
                        </li>
                        <li class="sidebar-nav-item {{ request()->routeIs('member.loans.*') ? 'active' : '' }}">
                            <a href="{{ route('member.loans.index') }}" class="sidebar-nav-link">
                                <i class="fas fa-hand-holding-usd"></i>
                                <span>Mes prêts</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h6 class="sidebar-section-title">Communication</h6>
                    <ul class="sidebar-nav-items">
                        {{-- Lien Messages désactivé car la route n'existe pas --}}
                        {{-- Lien Notifications désactivé car la route n'existe pas --}}
                    </ul>
                </div>
            @endif

            <!-- Menu commun à tous les utilisateurs -->
            <div class="sidebar-section">
                <h6 class="sidebar-section-title">Compte</h6>
                <ul class="sidebar-nav-items">
                    <li class="sidebar-nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <a href="{{ route('profile.edit') }}" class="sidebar-nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Mon profil</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="sidebar-nav-link btn btn-link text-danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</aside>

<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
        color: #fff;
        overflow-y: auto;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        color: #fff;
        text-decoration: none;
        font-size: 1.25rem;
        font-weight: 600;
    }

    .sidebar-brand i {
        margin-right: 0.75rem;
        font-size: 1.5rem;
    }

    .sidebar-section {
        padding: 1rem 0;
    }

    .sidebar-section-title {
        padding: 0 1.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.75rem;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.5);
    }

    .sidebar-nav-items {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-nav-item {
        margin: 0.25rem 0;
    }

    .sidebar-nav-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .sidebar-nav-link:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar-nav-link i {
        margin-right: 0.75rem;
        width: 1.25rem;
        text-align: center;
    }

    .sidebar-nav-item.active .sidebar-nav-link {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar-nav-link.btn-link {
        width: 100%;
        text-align: left;
        padding: 0.75rem 1.5rem;
        border: none;
        background: none;
    }

    .sidebar-nav-link.btn-link:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Scrollbar personnalisée */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }
    }
</style>
