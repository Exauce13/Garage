<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReparationRequest;
use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Voiture;
use App\Models\Camion;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Mail\Commande;
use Illuminate\Support\Facades\Mail;

class ReparationController extends Controller
{
    public function formsreparation(User $user)
    {
        return view('formesreparation');
    }
    public function reparation(ReparationRequest $reparer)
    {
        $services = json_encode($reparer->services);
        $data = [
            'user_id' => Auth::id(),
            'user_email'=> Auth::user()->email, // Ajout de l'utilisateur connecté
            'marque' => $reparer->marque,
            'annee' => $reparer->annee,
            'immatriculation' => $reparer->immatriculation,
            'modele' => $reparer->modele,
            'services' => $services
        ];
        $vehicule = null;
        switch ($reparer->type) {
            case 'moto':
                Moto::create($data);
                break;
            case 'voiture':
                Voiture::create($data);
                break;
            case 'camion':
                Camion::create($data);
                break;
    }
       Mail::to(Auth::user()->email)->send(new Commande());

    return back()->with('success', 'Véhicule ajouté avec succès !');
}


    public function mesReparationsMoto()
    {
        $mes_reparations = Moto::where('user_id', Auth::id())->get();
        return view('moto', [
            'mesreparations' => $mes_reparations
        ]);
    }
    public function mesReparationsVoiture()
    {
        $mes_reparations = Voiture::where('user_id', Auth::id())->get();
        return view('voiture', [
            'mesreparations' => $mes_reparations
        ]);
    }
    public function mesReparationsCamion()
    {
        $mes_reparations = Camion::where('user_id', Auth::id())->get();
        return view('camion', [
            'mesreparations' => $mes_reparations
        ]);
    }
}
