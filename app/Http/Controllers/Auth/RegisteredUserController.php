<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:members,phone'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);


        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Créer le membre associé
        Member::create([
            'first_name' => $request->name,
            'last_name' => '',
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => '',
            'is_active' => true,
            'user_id' => $user->id,
        ]);

        // Attribuer le rôle "member" par défaut (toujours synchroniser)
        if (method_exists($user, 'syncRoles')) {
            $user->syncRoles(['member']);
        } elseif (method_exists($user, 'assignRole')) {
            $user->assignRole('member');
        } else {
            $user->role = 'member';
            $user->save();
        }

        event(new Registered($user));

        // Rediriger vers la page de connexion après inscription
        return redirect()->route('login')->with('success', 'Inscription réussie. Veuillez vous connecter.');
    }
}
