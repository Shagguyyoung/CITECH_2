<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memoire extends Model
{
    protected $fillable = [
        'filiere_id',
        'theme',
        'description',
        'lien',
        'annee'
    ];

    // 🔗 Un mémoire appartient à une filière
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    // 🔗 relation avec auditeurs
    public function auditeurs()
    {
        return $this->belongsToMany(
            Auditeur::class,
            'memoire_auditeur',
            'memoire_id',
            'auditeur_id'
        );
    }
}
