<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eprojet extends Model
{
    protected $fillable = [
        'filiere_id',
        'titre',
        'description',
        'annee',
        'client',
        'statut'
    ];

    protected $casts = [
        'statut' => 'string'
    ];

    // 🔗 Un e-projet appartient à une filière
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    // 🔗 Relation avec les auditeurs (many-to-many)
    public function auditeurs()
    {
        return $this->belongsToMany(
            Auditeur::class,
            'eprojet_auditeur',
            'eprojet_id',
            'auditeur_id'
        )->withTimestamps();
    }

    // 🔗 Relation avec les documents (one-to-many)
    public function documents()
    {
        return $this->hasMany(EprojetDocument::class);
    }
}
