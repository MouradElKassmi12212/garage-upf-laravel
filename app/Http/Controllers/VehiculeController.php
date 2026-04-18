<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule; // Très important pour parler à la base de données

class VehiculeController extends Controller
{
    // 1. Afficher le formulaire
    public function create() {
        return view('ajouter_vehicule');
    }

    // 2. Enregistrer la voiture
    public function store(Request $request) {
        Vehicule::create([
            'immatriculation' => $request->immatriculation,
            'marque'          => $request->marque,
            'modele'          => $request->modele,
            'client_nom'      => $request->client_nom,
            'description_panne' => $request->description_panne,
        ]);

        return "✅ Succès ! La voiture a bien été ajoutée au garage UPF.";
    }
    // Afficher toutes les voitures
    public function index() {
    $toutesLesVoitures = Vehicule::all(); // On récupère TOUT de la base de données
    return view('liste_vehicules', ['voitures' => $toutesLesVoitures]);
}
}