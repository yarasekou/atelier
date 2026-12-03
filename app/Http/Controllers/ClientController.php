<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Affiche la liste des clients de l'artisan connecté.
     */
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->get();
        return view('clients.index', compact('clients'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Enregistre un nouveau client en base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        auth()->user()->clients()->create($validated);

        return redirect()->route('clients.index')->with('success', 'Client ajouté avec succès !');
    }

    public function show(Client $client) { }
    public function edit(Client $client) { }
    public function update(Request $request, Client $client) { }
    public function destroy(Client $client) { }
}