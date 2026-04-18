<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;

Route::get('/', function () {
    return view('welcome');
});

// Route pour afficher le formulaire
Route::get('/vehicules/ajouter', [VehiculeController::class, 'create']);

// Route pour enregistrer les données (Action du formulaire)
Route::post('/vehicules/enregistrer', [VehiculeController::class, 'store'])->name('vehicule.store');
Route::get('/vehicules', [VehiculeController::class, 'index']);
// Cette ligne lie l'URL /vehicules à la fonction index du Controller
Route::get('/vehicules', [App\Http\Controllers\VehiculeController::class, 'index']);