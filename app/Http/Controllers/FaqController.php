<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Affiche la page "FAQ".
     */
    public function index()
    {
        return view('templates.template1.partials.faq'); // Assurez-vous que la vue `faq.blade.php` existe
    }
}