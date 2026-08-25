<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExperienceProfessionnelle extends Model
{
    use HasFactory;

    protected $table = 'experiences_professionnelles';

    protected $guarded = ['id'];

    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }
}
