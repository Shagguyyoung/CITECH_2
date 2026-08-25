<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'categorie_id',
        'libelle',
        'type',
        'score'
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }
}

