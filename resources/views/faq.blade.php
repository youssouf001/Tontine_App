@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">Questions Fréquemment Posées</h1>

        <div class="space-y-6">
            <!-- Section Membres -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Questions pour les Membres</h2>
                
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Comment puis-je rejoindre une tontine ?</h3>
                        <p class="text-gray-700">
                            Pour rejoindre une tontine, vous devez d'abord créer un compte sur notre plateforme. 
                            Ensuite, vous pouvez soit rejoindre une tontine existante en utilisant un code d'invitation, 
                            soit créer votre propre tontine.
                        </p>
                    </div>

                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Comment effectuer un paiement ?</h3>
                        <p class="text-gray-700">
                            Les paiements peuvent être effectués directement depuis votre tableau de bord. 
                            Nous acceptons plusieurs méthodes de paiement sécurisées, y compris les transferts bancaires 
                            et les paiements mobiles.
                        </p>
                    </div>

                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Comment suivre mes paiements ?</h3>
                        <p class="text-gray-700">
                            Vous pouvez suivre tous vos paiements dans la section "Paiements" de votre tableau de bord. 
                            Un historique détaillé est disponible avec les dates, montants et statuts de chaque transaction.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Section Gérants -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Questions pour les Gérants</h2>
                
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Comment gérer les membres de ma tontine ?</h3>
                        <p class="text-gray-700">
                            En tant que gérant, vous avez accès à un tableau de bord complet pour gérer les membres, 
                            suivre les paiements, et générer des rapports. Vous pouvez inviter de nouveaux membres 
                            et gérer les permissions.
                        </p>
                    </div>

                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Comment générer des rapports ?</h3>
                        <p class="text-gray-700">
                            Les rapports peuvent être générés depuis la section "Rapports" de votre tableau de bord. 
                            Vous pouvez créer des rapports personnalisés sur les paiements, les membres, et les tours.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Section Générale -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Questions Générales</h2>
                
                <div class="space-y-4">
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Est-ce que mes données sont sécurisées ?</h3>
                        <p class="text-gray-700">
                            Oui, nous utilisons des protocoles de sécurité avancés pour protéger vos données. 
                            Toutes les transactions sont cryptées et nous respectons les normes de protection des données.
                        </p>
                    </div>

                    <div class="border-b pb-4">
                        <h3 class="text-lg font-medium mb-2">Que faire en cas de problème ?</h3>
                        <p class="text-gray-700">
                            En cas de problème, vous pouvez contacter notre support client via le formulaire de contact 
                            ou par email. Notre équipe est disponible pour vous aider 24/7.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 