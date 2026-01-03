<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Pour ce projet, l'enregistrement est désactivé
        return redirect('login')->with('status', 'Veuillez contacter l\'administrateur pour créer un compte.');
    }
}
