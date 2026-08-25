<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fichier extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relation many-to-many avec Classe
    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'classe_fichier');
    }
}
