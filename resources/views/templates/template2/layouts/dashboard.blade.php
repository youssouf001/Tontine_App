<!-- resources/views/dashboard.blade.php -->
<x-app-layout>

<x-slot name="content1">
    
@section('content1')
@php
    // Définir des valeurs par défaut pour les variables si elles ne sont pas passées par le contrôleur
    $totalMembers = $totalMembers ?? 150;
    $totalContributions = $totalContributions ?? 500000;
    $totalTours = $totalTours ?? 12;
    $totalPayments = $totalPayments ?? 300000;
    $upcomingTours = $upcomingTours ?? []; // Assurez-vous que $upcomingTours est défini
    $recentMembers = $recentMembers ?? []; // Assurez-vous que $recentMembers est défini
    $newMembers = $newMembers ?? []; // Assurez-vous que $newMembers est défini
@endphp

<div class="content">
    <!-- Inclure les partials -->
    @include('templates.template2.partials.widgets', [
        'totalMembers' => $totalMembers,
        'totalContributions' => $totalContributions,
        'totalTours' => $totalTours,
        'totalPayments' => $totalPayments,
    ])

    @include('templates.template2.partials.graphiques')

    @include('templates.template2.partials.tableaux', [
        'upcomingTours' => $upcomingTours, // Passer $upcomingTours au partial
    ])

    @include('templates.template2.partials.statistiques', [
        'recentMembers' => $recentMembers, // Passer $recentMembers au partial
        'newMembers' => $newMembers, // Passer $newMembers au partial
    ])
</div>
</x-slot>

</x-app-layout>
