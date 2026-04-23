<?php

use App\Http\Controllers\AdminEmployeController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\GrapheController;
use App\Http\Controllers\ReparationController;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RedirectIfAuthenticated;

Route::get('/', function () {
    return view('accueil');
})->name('accueil');
Route::middleware(['guest'])->group(function(){
    Route::get('/inscription', [InscriptionController::class, 'formulaire'])->name('inscrit');
    Route::post('/insciption', [InscriptionController::class, 'information'])->name('inscription');
    Route::get('/connecter', [InscriptionController::class, 'log'])->name('conecte');
    Route::post('/connecter', [InscriptionController::class, 'authenticate'])->name('conete');
});

Route::middleware(['auth'])->group(function(){
    Route::get('/home', function(){
        return view('page1');
    })->name('home');
    Route::get('/deconnexion', [InscriptionController::class, 'logout'])->name('logout');
    Route::get('/reparation', [ReparationController::class, 'formsreparation'])->name('repe');
    Route::post('/reparation', [ReparationController::class, 'reparation'])->name('reparation');
    Route::get('/moto', [ReparationController::class, 'mesReparationsMoto'])->name('moto');
    Route::get('/voiture', [ReparationController::class, 'mesReparationsVoiture'])->name('voiture');
    Route::get('/camion', [ReparationController::class, 'mesReparationsCamion'])->name('camion');
    Route::get('/employes', [AdminEmployeController::class, 'dashboard'])->name('employespageaccueil');
    Route::get('/employe', [AdminEmployeController::class, 'pageaceuil'])->name('adminpageaccueil');
    Route::get('/clients', [AdminEmployeController::class, 'listutilisateurs'])->name('clients');
    Route::get('/modification/{user}/edit', [AdminEmployeController::class, 'oneuser'])->name('modifier');
    Route::put('/formsmodification/{user}/update', [AdminEmployeController::class, 'updateStatut'])->name('formmodifier');
    Route::get('/motos', [AdminEmployeController::class, 'listmotos'])->name('motos');
    Route::get('/voitures', [AdminEmployeController::class, 'listvoiture'])->name('voitures');
    Route::get('/camions', [AdminEmployeController::class, 'listcamions'])->name('camions');
    Route::get('/chart', [GrapheController::class, 'index'])->name('chart');
    Route::get('/chart-data', [GrapheController::class, 'getChartData']);
    Route::get('/camiong', [GrapheController::class, 'inde'])->name('charts');
    Route::get('/camionsgr', [GrapheController::class, 'graphecamion']);
    Route::get('/voituresg', [GrapheController::class, 'vue'])->name('char');
    Route::get('/voituresgr', [GrapheController::class, 'graphevoiture']);
    Route::get('/reparationm', [AdminEmployeController::class, 'Motorep'])->name('repam');
    Route::post('/repm/{id}', [AdminEmployeController::class, 'reparationmoto'])->name('reparationmoto');
    Route::get('/reparationv', [AdminEmployeController::class, 'Voiturerep'])->name('repav');
    Route::post('/repv/{id}', [AdminEmployeController::class, 'reparationvoiture'])->name('repv');
    Route::get('/reparationc', [AdminEmployeController::class, 'Camionrep'])->name('repac');
    Route::post('/repc/{id}', [AdminEmployeController::class, 'reparationcamion'])->name('repc');
    Route::get('/facture/{moto}/edit', [AdminEmployeController::class, 'factures'])->name('facture');
    Route::put('/factures/{moto}/facturemoto', [AdminEmployeController::class, 'facturestore'])->name('fact');
    Route::get('/facturev/{voiture}/edit', [AdminEmployeController::class, 'facture'])->name('factures');
    Route::put('/facturesv/{voiture}/facturemoto', [AdminEmployeController::class, 'facturestorev'])->name('factv');
    Route::get('/facturec/{camion}/edit', [AdminEmployeController::class, 'facturec'])->name('facturec');
    Route::put('/facturesc/{camion}/facturemoto', [AdminEmployeController::class, 'facturestorec'])->name('factc');

});

