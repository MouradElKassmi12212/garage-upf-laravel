<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;

    // Cette ligne autorise Laravel à remplir ces colonnes automatiquement
    protected $fillable = [
        'immatriculation', 
        'marque', 
        'modele', 
        'client_nom', 
        'description_panne'
    ];
}