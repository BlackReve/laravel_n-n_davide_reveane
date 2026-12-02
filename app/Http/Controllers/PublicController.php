<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use Exception;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function homepage()
    {
        return view('welcome');
    }

    public function contatti()
    {
        return view('contatti');
    }

    public function contattaci(ContactRequest $request)
    {
        $user = $request->input('user');
        $email = $request->input('email');
        $message = $request->input('message');
        $userData = compact('user', 'email', 'message');

        try {
            Mail::to($email)->send(new ContactMail($userData));
        } catch (Exception $e) {
            return redirect()->route('homepage')->with('emailError', "C'è stato un errore, riprova più tardi");
        }

        return redirect()->route('homepage')->with('emailSent', 'Hai correttamente inviato una email!');
    }
}
