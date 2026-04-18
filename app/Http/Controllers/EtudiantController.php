<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Obligatoire pour utiliser $request
use App\Models\Etudiant;    // Plus propre pour appeler le modèle

class EtudiantController extends Controller
{
    // 1. Afficher le formulaire
    public function create() 
    {
        return view('ajouter_etudiant');
    }

    // 2. Enregistrer l'étudiant
    public function store(Request $request) 
    {
        // On enregistre les données
        Etudiant::create($request->all());

        // On redirige vers la liste
        return redirect()->route('etudiants.index');
    }

    // 3. Afficher la liste
    public function index() 
    {
        $etudiants = Etudiant::all();
        return view('liste_etudiants', compact('etudiants'));
    }
}