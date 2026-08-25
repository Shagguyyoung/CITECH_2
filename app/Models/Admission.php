<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admission extends Model
{
    use HasFactory;

    // Nom de la table si différent du pluriel par défaut
    protected $table = 'admissions';

    // Colonnes autorisées pour l'assignation en masse
    protected $fillable = [
        'auditeur_id',
        'decision',
        'centre',
		'Dec_co',
    ];

    /**
     * Relation avec l'auditeur
     */
    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }

    /**
     * Obtenir les passages de test de l'auditeur
     */
    public function testPassages()
    {
        return $this->hasManyThrough(
            TestPassage::class,
            Auditeur::class,
            'id_auditeur',
            'auditeur_id',
            'auditeur_id',
            'id_auditeur'
        );
    }

    /**
     * Obtenir le dernier test passage terminé de l'auditeur
     */
    public function dernierTest()
    {
        return $this->hasManyThrough(
            TestPassage::class,
            Auditeur::class,
            'id_auditeur',
            'auditeur_id',
            'auditeur_id',
            'id_auditeur'
        )->where('statut', 'termine')->latest()->limit(1);
    }
}
