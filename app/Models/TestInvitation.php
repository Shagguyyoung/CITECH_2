<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestInvitation extends Model
{
    protected $fillable = [
        'test_id',
        'auditeur_id',
        'date_invitation',
        'date_limite',
        'statut',
        'message'
    ];

    protected $dates = ['date_invitation', 'date_limite'];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }

    public function passage()
    {
        return $this->hasOne(TestPassage::class, 'test_id', 'test_id')
                    ->where('auditeur_id', $this->auditeur_id);
    }
}
