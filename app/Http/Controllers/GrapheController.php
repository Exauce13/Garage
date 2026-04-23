<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Voiture;
use App\Models\Camion;
use Illuminate\Support\Facades\DB;

class GrapheController extends Controller
{
    public function index()
    {
        return view('SuperAdmin.GrapheMotos');
    }

    public function getChartData()
    {
        $reparations = Moto::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
            ->where('reparations', "Réparer") // Filtre seulement les motos réparées
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        $labels = $reparations->pluck('mois')->map(function ($mois) {
            return date("F", mktime(0, 0, 0, $mois, 1)); // Convertit le mois en texte
        });

        $values = $reparations->pluck('total');

        return response()->json(['labels' => $labels, 'values' => $values]);
    }
    public function vue()
    {
        return view('SuperAdmin.GrapheVoitures');
    }

    public function graphevoiture()
    {
        $reparations = Voiture::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
            ->where('reparations', "Réparer") // Filtre seulement les motos réparées
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        $label = $reparations->pluck('mois')->map(function ($mois) {
            return date("F", mktime(0, 0, 0, $mois, 1)); // Convertit le mois en texte
        });

        $values = $reparations->pluck('total');

        return response()->json(['labels' => $label, 'values' => $values]);
    }
    public function inde()
    {
        return view('SuperAdmin.GrapheCamions');
    }

    public function graphecamion()
    {
        $reparations = Camion::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
            ->where('reparations', "Réparer") // Filtre seulement les motos réparées
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        $labls = $reparations->pluck('mois')->map(function ($mois) {
            return date("F", mktime(0, 0, 0, $mois, 1)); // Convertit le mois en texte
        });

        $values = $reparations->pluck('total');

        return response()->json(['labels' => $labls, 'values' => $values]);
    }
}
