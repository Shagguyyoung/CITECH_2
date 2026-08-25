<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreCategorie extends Model
{
    protected $fillable = [
        'test_passage_id',
        'categorie_id',
        'score_obtenu',
        'score_max'
    ];

    public function passage()
    {
        return $this->belongsTo(TestPassage::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}
