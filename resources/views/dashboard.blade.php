<x-app-layout>
    <x-slot name="content1">
        <div class="container-fluid py-4">
            <!-- En-tête avec statistiques principales -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Total Membres</h6>
                                    <h2 class="mb-0">{{ $totalMembers }}</h2>
                                    <p class="mb-0 mt-2">
                                        <span class="text-white-50">
                                            <i class="fas fa-arrow-{{ $membersGrowth >= 0 ? 'up' : 'down' }}"></i>
                                            {{ abs($membersGrowth) }}% ce mois
                                        </span>
                                    </p>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Cotisations du Mois</h6>
                                    <h2 class="mb-0">{{ number_format($monthlyContributions, 0, ',', ' ') }} FCFA</h2>
                                    <p class="mb-0 mt-2">
                                        <span class="text-white-50">
                                            <i class="fas fa-arrow-{{ $contributionsGrowth >= 0 ? 'up' : 'down' }}"></i>
                                            {{ abs($contributionsGrowth) }}% vs mois dernier
                                        </span>
                                    </p>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-money-bill-wave fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Membres Actifs</h6>
                                    <h2 class="mb-0">{{ $activeMembers }}</h2>
                                    <p class="mb-0 mt-2">
                                        <span class="text-white-50">
                                            {{ $totalMembers > 0 ? round(($activeMembers / $totalMembers) * 100) : 0 }}% du total
                                        </span>
                                    </p>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-user-check fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Nouveaux Membres</h6>
                                    <h2 class="mb-0">{{ $newMembers }}</h2>
                                    <p class="mb-0 mt-2">
                                        <span class="text-white-50">Cette semaine</span>
                                    </p>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-user-plus fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques des membres archivés -->
            <div class="row mb-4">
                <div class="col-xl-4">
                    <div class="card bg-secondary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Total Archivés</h6>
                                    <h2 class="mb-0">{{ $archivedMembersCount }}</h2>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-archive fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Archivés (30j)</h6>
                                    <h2 class="mb-0">{{ $recentlyArchived }}</h2>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase mb-1">Restauration Possible</h6>
                                    <h2 class="mb-0">{{ $restorableMembers }}</h2>
                                </div>
                                <div class="icon-shape bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-trash-restore fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques et statistiques -->
            <div class="row mb-4">
                <div class="col-xl-8">
                    <div class="card shadow h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Évolution des Cotisations</h6>
                            <div class="dropdown">
                                <button class="btn btn-link text-muted" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-period="week">Cette semaine</a></li>
                                    <li><a class="dropdown-item" href="#" data-period="month">Ce mois</a></li>
                                    <li><a class="dropdown-item" href="#" data-period="year">Cette année</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="contributionsChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0">Répartition des Membres</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="membersDistributionChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activités récentes et tâches -->
            <div class="row">
                <div class="col-xl-8">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Activités Récentes</h6>
                            <a href="#" class="btn btn-sm btn-primary">Voir tout</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0">Membre</th>
                                            <th class="border-0">Action</th>
                                            <th class="border-0">Montant</th>
                                            <th class="border-0">Date</th>
                                            <th class="border-0">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentActivities as $activity)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $activity->member->photo_url ?? asset('images/default-avatar.png') }}" 
                                                             class="rounded-circle me-2" 
                                                             style="width: 32px; height: 32px; object-fit: cover;" 
                                                             alt="Photo">
                                                        <div>
                                                            <div class="fw-bold">{{ $activity->member->full_name }}</div>
                                                            <small class="text-muted">{{ $activity->member->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $activity->action }}</td>
                                                <td>{{ number_format($activity->amount, 0, ',', ' ') }} FCFA</td>
                                                <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $activity->status_color }}">
                                                        {{ $activity->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="fas fa-history fa-2x mb-2"></i>
                                                        <p>Aucune activité récente</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0">Tâches à Faire</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($tasks as $task)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="task{{ $task->id }}">
                                                <label class="form-check-label" for="task{{ $task->id }}">
                                                    {{ $task->description }}
                                                </label>
                                            </div>
                                            <small class="text-muted">{{ $task->due_date->format('d/m/Y') }}</small>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-tasks fa-2x mb-2"></i>
                                            <p>Aucune tâche en attente</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Graphique des cotisations
            const contributionsCtx = document.getElementById('contributionsChart').getContext('2d');
            new Chart(contributionsCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($contributionsChart['labels']) !!},
                    datasets: [{
                        label: 'Cotisations',
                        data: {!! json_encode($contributionsChart['data']) !!},
                        borderColor: '#3498DB',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' FCFA';
                                }
                            }
                        }
                    }
                }
            });

            // Graphique de répartition des membres
            const distributionCtx = document.getElementById('membersDistributionChart').getContext('2d');
            new Chart(distributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Actifs', 'Inactifs', 'Nouveaux'],
                    datasets: [{
                        data: [
                            {{ $activeMembers }},
                            {{ $totalMembers - $activeMembers }},
                            {{ $newMembers }}
                        ],
                        backgroundColor: [
                            '#2ECC71',
                            '#E74C3C',
                            '#3498DB'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Gestion des tâches
            document.querySelectorAll('.form-check-input').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    if (this.checked) {
                        label.style.textDecoration = 'line-through';
                        label.style.color = '#95A5A6';
                    } else {
                        label.style.textDecoration = 'none';
                        label.style.color = '#2C3E50';
                    }
                });
            });
        </script>
        @endpush
    </x-slot>
</x-app-layout> 