<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\User;
use App\Models\Member;
use App\Models\Session;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        $tours = Tour::with(['gerant', 'participants'])
            ->latest()
            ->paginate(10);

        return view('admin.tours.index', compact('tours'));
    }
    public function show($id)
    {
        $tour = Tour::with(['gerant', 'members'])->findOrFail($id);
        return view('admin.tours.show', compact('tour'));
    }

    public function create()
    {
        $sessions = Session::where('is_active', true)->get();
        $users = User::role('member')->get();
        return view('admin.tours.create', compact('sessions', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'montant' => 'required|numeric|min:0',
            'session_id' => 'required|exists:sessions,id',
            'nombre_participants' => 'required|integer|min:1',
            'participants' => 'required|array',
            'participants.*' => 'exists:users,id'
        ]);

        $tour = Tour::create([
            'nom' => $validated['nom'],
            'description' => $validated['description'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'montant' => $validated['montant'],
            'session_id' => $validated['session_id'],
            'nombre_participants' => $validated['nombre_participants'],
            'created_by' => auth()->user()->id
        ]);

        $tour->participants()->attach($validated['participants']);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour créé avec succès.');
    }

    public function edit(Tour $tour)
    {
        $gerants = User::role('gerant')->get();
        $members = Member::where('is_active', true)->get();
        return view('admin.tours.edit', compact('tour', 'gerants', 'members'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'montant' => 'required|numeric|min:0',
            'gerant_id' => 'required|exists:users,id',
            'members' => 'required|array',
            'members.*' => 'exists:members,id'
        ]);

        $tour->update([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'montant' => $validated['montant'],
            'gerant_id' => $validated['gerant_id']
        ]);

        $tour->members()->sync($validated['members']);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour mis à jour avec succès.');
    }

    public function destroy(Tour $tour)
    {
        $tour->members()->detach();
        $tour->delete();

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour supprimé avec succès.');
    }

    public function calendar()
    {
        $tours = Tour::with(['gerant', 'members'])
            ->get()
            ->map(function ($tour) {
                return [
                    'id' => $tour->id,
                    'title' => $tour->titre,
                    'start' => $tour->date_debut,
                    'end' => $tour->date_fin,
                    'url' => route('admin.tours.edit', $tour)
                ];
            });

        return view('admin.tours.calendar', compact('tours'));
    }
}
