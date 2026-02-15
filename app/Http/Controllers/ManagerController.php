<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ManagerController extends Controller
{
    /**
     * Assigne un rôle (manager/admin) et l'état actif à un gérant.
     */
    public function assignRole(Request $request, User $manager)
    {
        $validated = $request->validate([
            'role' => 'required|in:manager,admin',
            'is_active' => 'nullable|boolean',
        ]);

        $manager->role = $validated['role'];
        $manager->is_active = $request->has('is_active');
        $manager->save();

        // Synchroniser le rôle Spatie pour l'accès interface gérant
        if ($validated['role'] === 'manager') {
            $manager->syncRoles('gerant');
        } else {
            $manager->syncRoles($validated['role']);
        }

        return redirect()->route('admin.managers.index')
            ->with('success', 'Rôle du gérant mis à jour avec succès.');
    }

    public function index()
    {
        $managers = User::whereIn('role', ['manager', 'admin'])
            ->orderBy('name')
            ->paginate(10);
            
        return view('managers.index', compact('managers'));
    }

    public function create()
    {
        return view('managers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:1024',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'role' => 'manager',
            'is_active' => true,
        ]);

         // Attribution automatique du rôle "gerant"
        $user->assignRole('gerant');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profile-photos', 'public');
            $user->update(['photo' => $path]);
        }

        return redirect()->route('admin.managers.index')
            ->with('success', 'Gérant créé avec succès.');
    }

    public function show(User $manager)
    {
        // Récupérer les statistiques du gérant
        $stats = [
            'total_members' => $manager->members()->count(),
            'active_members' => $manager->members()->where('is_active', true)->count(),
            'total_contributions' => $manager->members()->sum('contribution_amount'),
            'recent_activities' => $manager->activities()->latest()->take(5)->get(),
        ];

        return view('managers.show', compact('manager', 'stats'));
    }

    public function edit(User $manager)
    {
        return view('managers.edit', compact('manager'));
    }

    public function update(Request $request, User $manager)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $manager->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:1024',
        ]);

        $manager->update($validated);

        if ($request->hasFile('photo')) {
            if ($manager->photo) {
                Storage::disk('public')->delete($manager->photo);
            }
            $path = $request->file('photo')->store('profile-photos', 'public');
            $manager->update(['photo' => $path]);
        }

        return redirect()->route('admin.managers.index')
            ->with('success', 'Gérant mis à jour avec succès.');
    }

    public function destroy(User $manager)
    {
        if ($manager->photo) {
            Storage::disk('public')->delete($manager->photo);
        }
        
        $manager->delete();

        return redirect()->route('admin.managers.index')
            ->with('success', 'Gérant supprimé avec succès.');
    }

    public function assign(User $manager)
    {
        return view('managers.assign', compact('manager'));
    }

    public function updateRole(Request $request, User $manager)
    {
        $validated = $request->validate([
            'role' => 'required|in:manager,admin',
            'is_active' => 'boolean',
        ]);

        $manager->update($validated);

        return redirect()->route('admin.managers.index')
            ->with('success', 'Rôle du gérant mis à jour avec succès.');
    }

    public function performance(User $manager)
    {
        // Récupérer les statistiques de performance du gérant
        $stats = [
            'total_members' => $manager->members()->count(),
            'active_members' => $manager->members()->where('is_active', true)->count(),
            'total_contributions' => $manager->members()->sum('contribution_amount'),
            'recent_activities' => $manager->activities()->latest()->take(5)->get(),
        ];

        return view('managers.performance', compact('manager', 'stats'));
    }

    public function stats()
    {
        $stats = [
            'total_managers' => User::whereIn('role', ['manager', 'admin'])->count(),
            'active_managers' => User::whereIn('role', ['manager', 'admin'])->where('is_active', true)->count(),
            'total_members' => \App\Models\Member::count(),
            'total_contributions' => \App\Models\Contribution::sum('amount'),
            'managers_performance' => User::whereIn('role', ['manager', 'admin'])
                ->withCount('members')
                ->withSum('members', 'contribution_amount')
                ->get()
                ->map(function ($manager) {
                    return [
                        'name' => $manager->name,
                        'members_count' => $manager->members_count,
                        'total_contributions' => $manager->members_sum_contribution_amount,
                        'is_active' => $manager->is_active,
                        'id' => $manager->id,
                    ];
                }),
        ];

        return view('managers.stats', compact('stats'));
    }
} 