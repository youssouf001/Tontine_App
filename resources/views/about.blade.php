@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">À propos de nous</h1>
        
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-semibold mb-4">Notre Mission</h2>
            <p class="text-gray-700 mb-6">
                Notre plateforme de gestion de tontine vise à simplifier et moderniser la gestion des tontines traditionnelles. 
                Nous nous engageons à fournir des outils fiables et sécurisés pour faciliter la gestion des cotisations, 
                le suivi des paiements et la transparence des opérations.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-semibold mb-4">Notre Vision</h2>
            <p class="text-gray-700 mb-6">
                Nous aspirons à devenir la référence en matière de gestion de tontine en ligne, 
                en offrant une solution complète qui répond aux besoins des différents acteurs 
                (membres, gérants et administrateurs) tout en maintenant les valeurs traditionnelles 
                de confiance et de solidarité.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-semibold mb-4">Nos Valeurs</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Transparence dans toutes les opérations</li>
                <li>Sécurité des données et des transactions</li>
                <li>Innovation continue</li>
                <li>Service client réactif</li>
                <li>Respect des traditions</li>
            </ul>
        </div>
    </div>
</div>
@endsection 