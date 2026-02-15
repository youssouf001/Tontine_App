

 /**
     * Tirage du bénéficiaire du tour
     */
    public function tirage($id)
    {
        $tour = Tour::findOrFail($id);
        $beneficiaire = $tour->prochainBeneficiaire();

        if ($beneficiaire) {
            $tour->participants()->updateExistingPivot($beneficiaire->id, [
                'statut' => 'paye',
                'date_paiement' => now()
            ]);
            return back()->with('success', 'Bénéficiaire tiré : ' . ($beneficiaire->name ?? $beneficiaire->full_name ?? ''));
        } else {
            return back()->with('error', 'Aucun bénéficiaire en attente.');
        }
    }
<?php

use Illuminate\Http\Request;
use App\Models\Tour;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tours = Tour::with(['createur', 'participants'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $statistiques = [
            'total' => Tour::count(),
            'en_cours' => Tour::where('statut', 'en_cours')->count(),
            'termines' => Tour::where('statut', 'termine')->count(),
            'annules' => Tour::where('statut', 'annule')->count(),
        ];

        return view('tours.index', compact('tours', 'statistiques'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'participant')->get();
        return view('tours.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'session_id' => 'required|exists:sessions,id',
            'description' => 'nullable|string',
            'montant' => 'required|numeric|min:0',
            'nombre_participants' => 'required|integer|min:1',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id'
        ]);

        try {
            DB::beginTransaction();

            $tour = Tour::create([
                'nom' => $request->nom,
                'description' => $request->description,
                'montant' => $request->montant,
                'nombre_participants' => $request->nombre_participants,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'statut' => 'en_cours',
                'created_by' => auth()->id()
            ]);

            // Ajouter les participants au tour
            foreach ($request->participants as $index => $userId) {
                $tour->participants()->attach($userId, [
                    'ordre' => $index + 1,
                    'statut' => 'en_attente'
                ]);
            }

            DB::commit();

            return redirect()->route('tours.index')
                ->with('success', 'Le tour a été créé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la création du tour. Veuillez réessayer.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Afficher le calendrier des tours
     */
    public function calendar()
    {
        try {
            $tours = Tour::with(['members', 'paiements'])
                ->get()
                ->map(function ($tour) {
                    return [
                        'id' => $tour->id,
                        'title' => $tour->titre,
                        'start' => $tour->date_debut,
                        'end' => $tour->date_fin,
                        'montant' => $tour->montant,
                        'statut' => $tour->statut,
                        'backgroundColor' => $this->getStatusColor($tour->statut),
                        'borderColor' => $this->getStatusColor($tour->statut),
                        'textColor' => '#fff',
                        'extendedProps' => [
                            'description' => $tour->description,
                            'membres_count' => $tour->members->count(),
                            'paiements_count' => $tour->paiements->count(),
                            'montant_total' => $tour->paiements->sum('montant')
                        ]
                    ];
                });

            \Log::info('Données du calendrier:', ['tours' => $tours->toArray()]);

            return view('tours.calendar', compact('tours'));
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la récupération des tours pour le calendrier: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du calendrier.');
        }
    }

    private function getStatusColor($statut)
    {
        switch ($statut) {
            case 'en_cours':
                return '#28a745'; // Vert
            case 'termine':
                return '#dc3545'; // Rouge
            case 'en_attente':
                return '#ffc107'; // Jaune
            default:
                return '#6c757d'; // Gris
        }
    }
}
