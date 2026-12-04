<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Intervention;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Les chiffres clés
        $totalClients = $user->clients()->count();
        $totalInterventions = $user->interventions()->count();
        $interventionsEnAttente = $user->interventions()->where('status', 'en_attente')->count();

        // Les interventions du jour (on compare la date)
        $interventionsDuJour = $user->interventions()
            ->with('client')
            ->whereDate('intervention_date', today())
            ->orderBy('intervention_date')
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalInterventions',
            'interventionsEnAttente',
            'interventionsDuJour'
        ));
    }
}