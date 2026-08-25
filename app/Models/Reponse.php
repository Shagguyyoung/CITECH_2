<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    protected $fillable = ['question_id', 'libelle', 'score', 'est_correcte'];

    protected $casts = [
        'est_correcte' => 'boolean'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}

