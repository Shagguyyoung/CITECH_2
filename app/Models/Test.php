<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'filiere_id',
        'titre',
        'description',
        'duree_minutes',
        'actif'
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function categories()
    {
        return $this->hasMany(Categorie::class);
    }

    public function passages()
    {
        return $this->hasMany(TestPassage::class);
    }
}
