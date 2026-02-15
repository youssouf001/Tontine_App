<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du gérant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Informations personnelles -->
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold mb-4">Informations personnelles</h3>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    @if($manager->photo)
                                        <img src="{{ Storage::url($manager->photo) }}" alt="{{ $manager->name }}" class="w-20 h-20 rounded-full object-cover">
                                    @else
                                        <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-2xl text-gray-500">{{ substr($manager->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <h4 class="text-xl font-semibold">{{ $manager->name }}</h4>
                                        <p class="text-gray-600">{{ $manager->email }}</p>
                                    </div>
                                </div>
                                @if($manager->phone)
                                    <p><span class="font-semibold">Téléphone:</span> {{ $manager->phone }}</p>
                                @endif
                                @if($manager->address)
                                    <p><span class="font-semibold">Adresse:</span> {{ $manager->address }}</p>
                                @endif
                                <p><span class="font-semibold">Statut:</span> 
                                    <span class="px-2 py-1 rounded text-sm {{ $manager->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $manager->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Statistiques -->
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold mb-4">Statistiques</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded">
                                    <p class="text-sm text-blue-600">Total membres</p>
                                    <p class="text-2xl font-bold">{{ $stats['total_members'] }}</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded">
                                    <p class="text-sm text-green-600">Membres actifs</p>
                                    <p class="text-2xl font-bold">{{ $stats['active_members'] }}</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded">
                                    <p class="text-sm text-purple-600">Total contributions</p>
                                    <p class="text-2xl font-bold">{{ number_format($stats['total_contributions'], 0, ',', ' ') }} FCFA</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activités récentes -->
                    <div class="mt-6 bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-4">Activités récentes</h3>
                        @if($stats['recent_activities']->count() > 0)
                            <div class="space-y-4">
                                @foreach($stats['recent_activities'] as $activity)
                                    <div class="flex items-center space-x-4 border-b pb-4">
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-600">{{ $activity->description }}</p>
                                            <p class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">Aucune activité récente</p>
                        @endif
                    </div>

                    <!-- Boutons d'action -->
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('admin.managers.edit', $manager) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Modifier
                        </a>
                        <a href="{{ route('admin.managers.performance', $manager) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                            Voir les performances
                        </a>
                        <form action="{{ route('admin.managers.destroy', $manager) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce gérant ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 