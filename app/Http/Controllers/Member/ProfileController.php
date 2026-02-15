<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Affiche le formulaire d'édition du profil
     */
    public function edit()
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        $user = auth()->user();
        $member = $user->member;

        return view('member.profile.edit', compact('user', 'member'));
    }

    /**
     * Met à jour les informations du profil
     */
    public function update(Request $request)
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        $user = auth()->user();
        $member = $user->member;

        // Validation des données
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        // Mise à jour des informations
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $member->update([
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ]);

        return redirect()->route('member.profile.edit')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Met à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        // Vérifier si l'utilisateur est un membre
        if (!auth()->user()->member) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être un membre pour accéder à cette page.');
        }

        // Validation des données
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Mise à jour du mot de passe
        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('member.profile.edit')
            ->with('success', 'Votre mot de passe a été mis à jour avec succès.');
    }
} 