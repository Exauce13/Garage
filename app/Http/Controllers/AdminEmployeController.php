<?php

namespace App\Http\Controllers;

use App\Http\Requests\FactureRequest;
use App\Mail\CamionMail;
use App\Mail\VoitureMail;
use App\Notifications\AdminPromotionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Moto;
use App\Models\Voiture;
use App\Models\Camion;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Mail\PromotionMail;
use App\Mail\MotoMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\InscriptionRequest;
use App\Http\Requests\ReparationRequest;

class AdminEmployeController extends Controller
{
    #page d'accueil des superAdmin
    public function pageaceuil()
    {
        if (!Auth::check() || !Gate::allows('superAdmin')) {
            abort(403); // Interdit l'accès si l'utilisateur n'est pas connecté ou n'est pas superAdmin
            }
            return view('SuperAdmin.page');
    }
    #cette méthode permettra aux superAdmins de récupérer la liste de tous les utilisateurs
    public function listutilisateurs()
    {
        if (!Gate::allows('superAdmin')) {
            abort(403);
        }
        $utilisateurs = User::all();
        return view ('SuperAdmin.listeusers', [
            'utilisateurs'=>$utilisateurs
        ]);
    }
    #cette méthode permet de modifier le statut d'un utilisateur
    public function updateStatut(Request $request, User $user)
    {
        if (!Gate::allows('superAdmin')) {
            abort(403, 'Seul un superAdmin peut changer les statut.');
        }
        $request->validate([
            'statut' => 'required|in:superAdmin,employes,users'
        ]);
        $user->statut = $request->statut;
        $user->save();
        Mail::to($user->email)->send(new PromotionMail($user));
        return redirect("clients")->with('success', 'Statut mis à jour.');
    }
    #cette méthode permet de récupérer un utilisateurs uniquement
    public function oneuser(User $user)
    {
        if (!Gate::allows('superAdmin')) {
            abort(403, 'Seul un superAdmin peut changer les statut.');
        }
        return view('SuperAdmin.modifie', [
            'user' => $user
        ]);
    }
    #ces trois méthodes permettent aux superAdmins ainsi qu'aux employés d'avoir accès aux listes des véhicules enregistrés 
    public function listmotos()
    {
        if (!Gate::allows('superAdmin')) {
            abort(403);
        }
        $motos = Moto::all();
        return view ('SuperAdmin.listmotos', [
            'motos'=>$motos
        ]);
    }
    public function listvoiture()
    {
        if (!Gate::allows('superAdmin')) {
            abort(403);
        }
        $voitures = Voiture::all();
        return view ('SuperAdmin.listvoitures', [
            'voitures'=>$voitures
        ]);
    }
    public function listcamions()
    {
        if (!Gate::allows('superAdmin') ) {
            abort(403);
        }
        $camions = Camion::all();
        return view ('SuperAdmin.listcamions', [
            'camions'=>$camions
        ]);
    }
    # TOUTES LES METHODES SE TROUVANT CI-DESSOUS SONT LES METHODES QUI PERMETTENT AUX EMPLOYES DE FAIRE LEUR DIFFERENTE INTERACTIONS
    public function dashboard()
    {
        if (!Gate::allows('employes')) {
            abort(403, 'Accès refusé.');
        }
        return view('Employes.Emplodashboard');
    }
    public function Motorep()
    {
        if (!Gate::allows('employes')) {
            abort(403);
        }
        $motos = Moto::all();
        return view ('Employes.listmotos', [
            'motos'=>$motos
        ]);
    }
    public function Voiturerep()
    {
        if (!Gate::allows('employes')) {
            abort(403);
        }
        $voitures = Voiture::all();
        return view ('Employes.listevoitures', [
            'voitures'=>$voitures
        ]);
    }
    public function Camionrep()
    {
        if (!Gate::allows('employes') ) {
            abort(403);
        }
        $camions = Camion::all();
        return view ('Employes.listecamions', [
            'camions'=>$camions
        ]);
    }
    public function factures(Moto $moto)
    {
        return view('facture', [
            'moto' => $moto
        ]);
    }
    public function facturestore(Moto $moto, Request $request)
    {
            $moto->numero_facture = $request->numero_facture;
            $moto->type_vehicule =  $request->type_vehicule;
            $moto->montant_totale = $request->montant_totale;
            $moto->save();

    }
    public function facture(Voiture $voiture)
    {
        return view('facturev', [
            'voiture' => $voiture
        ]);
    }
    public function facturestorev(Voiture $voiture, Request $request)
    {
            $voiture->numero_facture = $request->numero_facture;
            $voiture->type_vehicule =  $request->type_vehicule;
            $voiture->montant_totale = $request->montant_totale;
            $voiture->save();
    }    
    public function facturec(Camion $camion)
    {
        return view('facturec', [
            'camion' => $camion
        ]);
    }
    public function facturestorec(Camion $camion, Request $request)
    {
            $camion->numero_facture = $request->numero_facture;
            $camion->type_vehicule =  $request->type_vehicule;
            $camion->montant_totale = $request->montant_totale;
            $camion->save();

    }
    #les trois méthodes ci dessous permettent de notifier que les véhicules sont réparer en renvoyant la valeur 1 à la base de donnée
    public function reparationmoto($id)
    {
        if (!Gate::allows('employes')) {
            abort(403, 'Accès refusé.');
        }
        $motoreparer = Moto::where('id', $id)->firstOrFail();//cette correction à été faite pour être sûr que l'id est bien une valeur numérique et non null ou une collection
        $motoreparer->reparation = "Réparer";
        $motoreparer->save();
        Mail::to($motoreparer->user_email)->send(new MotoMail($motoreparer));
        return redirect()->route('repam');
    }
    public function reparationvoiture($id)
    {
        $voitureparer = Voiture::where('id', $id)->firstOrFail();
        $voitureparer->reparations = "Réparer";
        $voitureparer->save();
        Mail::to($voitureparer->user_email)->send(new VoitureMail($voitureparer));
        return redirect()->route('repav');
    }
    public function reparationcamion($id)
    {
        $camionreparer = Camion::where('id', $id)->firstOrFail();
        $camionreparer->reparations = "Réparer";
        $camionreparer->save();
        Mail::to($camionreparer->user_email)->send(new CamionMail($camionreparer));
        return redirect()->route('repac');
    }

}
