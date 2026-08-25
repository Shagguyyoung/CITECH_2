<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortailPublic extends Model
{
    use HasFactory;

    protected $table = 'portail_public';

    protected $fillable = [
        'ecole_id',
        'lien_youtube',
        'texte_descriptif',
        'texte_defilant',
    ];

    // Relation avec l'école
    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }

    // Dans Team.php
public function images()
{
    return $this->morphMany(Image::class, 'related', 'related_type', 'related_id');
}

}
