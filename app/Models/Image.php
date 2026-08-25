<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'path',
        'related_type',
        'related_id',
        'alt_text',
    ];

    // Relation polymorphe (optionnel si tu veux)
    public function related()
    {
        return $this->morphTo(null, 'related_type', 'related_id');
    }
}
