<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReponseAuditeur extends Model
{
    protected $table = 'reponse_auditeur';

    protected $fillable = [
        'test_passage_id',
        'question_id',
        'reponse_id',
        'reponse_texte',
        'score_obtenu'
    ];

    public function passage()
    {
        return $this->belongsTo(TestPassage::class, 'test_passage_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function reponse()
    {
        return $this->belongsTo(Reponse::class);
    }
}
