<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Client;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    public function index()
    {
        // On récupère les interventions de l'utilisateur, avec les infos du client
        $interventions = auth()->user()->interventions()->with('client')->latest()->get();
        return view('interventions.index', compact('interventions'));
    }

    public function create()
    {
        // On a besoin de la liste des clients pour le menu déroulant
        $clients = auth()->user()->clients()->orderBy('name')->get();
        return view('interventions.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id', // Le client doit exister
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'intervention_date' => 'required|date',
            'status' => 'required|in:en_attente,en_cours,termine',
        ]);

        // On ajoute l'user_id de l'artisan connecté
        $validated['user_id'] = auth()->id();

        Intervention::create($validated);

        return redirect()->route('interventions.index')->with('success', 'Intervention créée avec succès !');
    }

    public function show(Intervention $intervention) { }
    public function edit(Intervention $intervention) {
        // On a besoin de la liste des clients pour le menu déroulant
        $clients = auth()->user()->clients()->orderBy('name')->get();
        return view('interventions.edit', compact('intervention', 'clients'));
    }
    public function update(Request $request, Intervention $intervention) {
           $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'intervention_date' => 'required|date',
            'status' => 'required|in:en_attente,en_cours,termine',
        ]);

        $intervention->update($validated);

        return redirect()->route('interventions.index')->with('success', 'Intervention modifiée avec succès !');
    }
    public function destroy(Intervention $intervention) {
        $intervention->delete();
        return redirect()->route('interventions.index')->with('success', 'Intervention supprimée avec succès !');
    }

        public function pdf(Intervention $intervention)
    {
        // On charge les données du client et de l'artisan pour le PDF
        $intervention->load('client', 'user');

        // On génère le PDF à partir d'une vue Blade
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('interventions.pdf', compact('intervention'));

        // On télécharge le fichier
        return $pdf->download('devis-intervention-' . $intervention->id . '.pdf');
    }
}