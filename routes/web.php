<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;

// Page d'accueil (optionnel)
Route::get('/', function () {
    return view('welcome');
});

// --- ROUTES SMART CAMPUS UPF ---

// 1. Afficher la liste des étudiants
Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');

// 2. Afficher le formulaire d'inscription
Route::get('/etudiants/ajouter', [EtudiantController::class, 'create'])->name('etudiants.create');

// 3. Enregistrer un étudiant dans la base
Route::post('/etudiants/enregistrer', [EtudiantController::class, 'store'])->name('etudiants.store');

// 4. (Futur) Afficher les notes d'un étudiant
// Route::get('/etudiants/{id}/notes', [EtudiantController::class, 'showNotes']);