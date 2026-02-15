<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Performance du Gérant') }} - {{ $manager->name }}
            </h2>
            <a href="{{ route('admin.managers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations du gérant -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $manager->profile_photo_url }}" alt="{{ $manager->name }}" 
                            class="h-20 w-20 rounded-full object-cover">
                        <div>
                            <h3 class="text-lg font-semibold">{{ $manager->name }}</h3>
                            <p class="text-gray-600">{{ $manager->email }}</p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-phone mr-1"></i>{{ $manager->phone }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Total Membres</p>
                                <p class="text-2xl font-semibold">{{ $stats['total_members'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-500">
                                <i class="fas fa-user-check text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Membres Actifs</p>
                                <p class="text-2xl font-semibold">{{ $stats['active_members'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                                <i class="fas fa-money-bill-wave text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Total Cotisations</p>
                                <p class="text-2xl font-semibold">{{ number_format($stats['total_contributions'], 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                                <i class="fas fa-chart-line text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-500">Performance</p>
                                <p class="text-2xl font-semibold">85%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Évolution des membres</h3>
                        <canvas id="membersChart" height="300"></canvas>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Évolution des cotisations</h3>
                        <canvas id="contributionsChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Activités récentes -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Activités récentes</h3>
                    <div class="space-y-4">
                        @forelse ($stats['recent_activities'] as $activity)
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-circle text-blue-500"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium">{{ $activity->description }}</p>
                                    <p class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Aucune activité récente</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Données pour les graphiques (à remplacer par des données réelles)
        const membersData = {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
            datasets: [{
                label: 'Nombre de membres',
                data: [12, 19, 15, 25, 22, 30],
                borderColor: 'rgb(59, 130, 246)',
                tension: 0.1
            }]
        };

        const contributionsData = {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
            datasets: [{
                label: 'Montant des cotisations',
                data: [150000, 200000, 180000, 250000, 220000, 300000],
                borderColor: 'rgb(16, 185, 129)',
                tension: 0.1
            }]
        };

        // Configuration des graphiques
        const config = {
            type: 'line',
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        };

        // Création des graphiques
        new Chart(
            document.getElementById('membersChart'),
            {
                ...config,
                data: membersData
            }
        );

        new Chart(
            document.getElementById('contributionsChart'),
            {
                ...config,
                data: contributionsData
            }
        );
    </script>
    @endpush
</x-app-layout> 