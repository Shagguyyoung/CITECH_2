<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParcoursUniversitaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'auditeur_id',
        'diplome',
        'universite',
        'annee',
        'niveau_bac',
        'image'
    ];

    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }
}
