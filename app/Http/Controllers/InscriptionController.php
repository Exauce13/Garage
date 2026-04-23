<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthenticateRequest;
use App\Http\Requests\InscriptionRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class InscriptionController extends Controller
{
    #retourne la vue où se trouve le formulaire d'inscription
    public function formulaire()
    {
        return view('Formsinscriptions');
    }
    #permet l'enregistrement des informations de l'utilisateurs lors de son inscription
    public function information(User $users, InscriptionRequest $request)
    {
        $users->name = $request->nom;
        $users->email = $request->email;
        $users->password = Hash::make($request->password);
        $users->save();
        return redirect()->route('accueil');
    }
    #retourne la page qui permet de se connecter lorsqu'on c'est déjà inscrit
    public function log()
    {
        return view('pageconnexion');
    }
    #cette méthode vérifie si les informations entrés pas l'utilisateurs correspondent à ceux dans la base de donnée
    public function authenticate(AuthenticateRequest $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            /*$user = Auth::user();

        # Redirection en fonction du rôle de l'utilisateur
        if ($user->statut === 'superAdmin') {
            return redirect()->intended(route('adminpageaccueil'));
        } elseif ($user->statut === 'employes') {
            return redirect()->intended(route('employespageaccueil'));
        }*/

        // Si le rôle n'est pas reconnu, on le redirige vers une page par défaut
        return redirect()->intended('home');
    }

    return back()->withErrors([
        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
    ])->onlyInput('email');
}

    #cette méthode permet de se déconnecter du site
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('accueil');
    }
}
