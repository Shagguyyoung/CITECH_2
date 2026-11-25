<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;

    // Nom de la table (optionnel mais explicite)
    protected $table = 'evenements';

    // Champs autorisés à l’insertion massive
    protected $fillable = [
        'nom_eve',
        'sous_titre',
        'contact',
        'adresse',
        'date',
        'heure',
        'lieu',
        'lien_1',
        'lien_2',
        'lien_3',
    ];

    // Cast de la date (très utile)
    protected $casts = [
        'date' => 'date',
    ];
}
