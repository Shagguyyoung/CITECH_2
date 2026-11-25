<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'ecole_id',
        'nom',
        'annee_debut',
        'annee_fin',
        'type_rentree',
        'num_promo',
        'is_open'
    ];

    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }

    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

     protected $casts = [
        'is_open' => 'boolean',
        'closed_at' => 'datetime',
    ];

    // Création automatique de num_promo et des classes







}
