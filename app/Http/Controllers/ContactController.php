<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Affiche la page contact
    public function index()
    {
        return view('contact');
    }

    // Envoie le formulaire
    public function send(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Envoi mail (optionnel)
        Mail::raw($request->message, function($message) use ($request){
            $message->to('contact@entreprise-btp.ci')
                    ->subject($request->subject)
                    ->from($request->email, $request->name);
        });

        return back()->with('success', 'Votre message a été envoyé avec succès !');
    }
}
