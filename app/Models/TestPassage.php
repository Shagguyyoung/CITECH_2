<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestPassage extends Model
{
    protected $fillable = [
        'test_id',
        'auditeur_id',
        'debut',
        'fin',
        'score_total',
        'score_max',
        'score_final',
        'bonus',
        'valide',
        'statut'
    ];

    protected $casts = [
        'debut' => 'datetime',
        'fin' => 'datetime',
        'score_total' => 'float',
        'bonus' => 'float',
        'score_max' => 'float'
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }

    public function reponses()
    {
        return $this->hasMany(ReponseAuditeur::class);
    }

    public function scoresCategories()
    {
        return $this->hasMany(ScoreCategorie::class);
    }
}

