<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortailInterne extends Model
{
    use HasFactory;

    protected $table = 'portail_interne';

    /**
     * Les champs qui peuvent être remplis en masse.
     */
    protected $fillable = [
        'filiere_id',
        'presentation',
        'programme',
        'modalite',
        'equipe',
        'image_path',
        'video_url',
    ];

    /**
     * Relation vers la classe associée.
     */
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
}
