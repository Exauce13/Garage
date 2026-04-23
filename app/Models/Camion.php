<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
    protected $fillable = [
        'user_id', 'user_email', 'marque', 'annee', 'immatriculation',
        'modele', 'services', 'numero_facture', 'type_vehicule', 'montant_totale'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    } 
}
