<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Paiement;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $demandesAdhesionEnAttente = 0;
            $paiementsEnAttenteGerant = 0;

            if (Auth::check() && Auth::user()->hasRole('gerant')) {
                // Récupérer les IDs des tontines du gérant connecté
                $tontineIds = \App\Models\Tontine::where('gerant_id', Auth::id())->pluck('id');

                // Compter les membres en attente pour ces tontines
                $demandesAdhesionEnAttente = DB::table('tontine_members')
                    ->whereIn('tontine_id', $tontineIds)
                    ->where('statut', 'en_attente')
                    ->count();

                // Compter les paiements en attente pour les tours de ces tontines
                $paiementsEnAttenteGerant = \App\Models\Paiement::where('statut', 'en_attente')
                    ->whereHas('tour', function ($query) use ($tontineIds) {
                        $query->whereIn('tontine_id', $tontineIds);
                    })
                    ->count();
            }
            $view->with('demandesAdhesionEnAttente', $demandesAdhesionEnAttente);
            $view->with('paiementsEnAttenteGerant', $paiementsEnAttenteGerant);

            $paiementsEnAttenteSidebar = 0;
            if (auth()->check() && auth()->user()->member) {
                $member = auth()->user()->member;
                $toursAPayer = Tour::whereHas('participants', function($q) use ($member) {
                        $q->where('users.id', $member->user_id);
                    })
                    ->where('date_fin', '>=', now())
                    ->get()
                    ->filter(function($tour) use ($member) {
                        return !\App\Models\Paiement::where('tour_id', $tour->id)
                            ->where('membre_id', $member->id)
                            ->exists();
                    });
                $paiementsEnAttenteSidebar = $toursAPayer->count();
            }
            $view->with('paiementsEnAttenteSidebar', $paiementsEnAttenteSidebar);
        });
    }
}
