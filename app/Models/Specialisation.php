<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'abreviation',
        'filiere_id',
        'niveau_id',
        'actif',
        'nb_promo'
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

     // ✅ AJOUTER CETTE RELATION
    public function classes()
    {
        return $this->hasMany(Classe::class, 'specialisation_id');
    }


}
