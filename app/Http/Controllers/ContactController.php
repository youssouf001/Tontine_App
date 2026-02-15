<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;

class ContactController extends Controller
{
    /**
     * Affiche la page de contact.
     */
    public function index()
    {
        return view('contact'); // Assurez-vous que la vue `contact.blade.php` existe
    }

    /**
     * Traite la soumission du formulaire de contact.
     */
    public function submit(Request $request)
    {
        // Validez les données du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Envoyez un e-mail (optionnel)
        Mail::to('contact@tontine.com')->send(new ContactFormSubmitted($request->all()));

        // Redirigez l'utilisateur avec un message de succès
        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès !');
    }
}