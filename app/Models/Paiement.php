<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $table = 'paiements';

    protected $fillable = [
        'auditeur_id',
        'echeancier_id', // correspond à la colonne de la migration
        'montant',
        'date_paiement',
        'mode_paiement',
        'reference',
        'img',
        'type_versement',
        'agence',
        'statut',
    ];

    /**
     * Relation avec l'auditeur
     */
    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }

    /**
     * Relation avec l'échéancier
     */
    public function echeancier()
    {
        return $this->belongsTo(Echeancier::class, 'echeancier_id', 'id');
    }
}
