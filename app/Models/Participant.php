<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    // Nom de la table (optionnel ici, mais clair)
    protected $table = 'participants';

    // Champs autorisés pour le mass assignment
    protected $fillable = [
        'id_evenement',
        'nom',
        'prenom',
        'pays',
        'email',
        'indicatif_pays',
        'telephone',
    ];

    /**
     * Relation avec l'événement (si tu as un model Evenement)
     */
    public function evenement()
    {
        return $this->belongsTo(Evenement::class, 'id_evenement');
    }
}
