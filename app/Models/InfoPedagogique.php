<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoPedagogique extends Model
{
    use HasFactory;

    protected $table = 'info_pedagogiques';

    /**
     * Les champs qui peuvent être remplis en masse.
     */
    protected $fillable = [
        'classe_id',
        'limite_candidature',
        'limite_admission',
        'rentree_pedagogique',
               'extranet',
     
    ];

    /**
     * Relation vers la classe associée.
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
}
