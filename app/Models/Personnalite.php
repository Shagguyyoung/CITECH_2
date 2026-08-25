<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnalite extends Model
{
    protected $fillable = [
        'nom', 'metier', 'niveau', 'description', 'photo', 'ecole'
    ];

    public function filieres()
{
    return $this->belongsToMany(Filiere::class);
}


    public function ecoles()
{
    return $this->belongsToMany(Ecole::class, 'ecole_personnalite');
}

protected $appends = ['photo_url'];

public function getPhotoUrlAttribute()
{
    return $this->photo ? asset('storage/' . $this->photo) : null;
}

}
