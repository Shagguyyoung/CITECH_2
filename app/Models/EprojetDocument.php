<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EprojetDocument extends Model
{
    protected $table = 'eprojet_documents';

    protected $fillable = [
        'eprojet_id',
        'chemin_fichier',
        'nom_original',
        'type_fichier',
        'taille',
        'description'
    ];

    // 🔗 Un document appartient à un e-projet
    public function eprojet()
    {
        return $this->belongsTo(Eprojet::class);
    }

    // Helper pour obtenir l'URL du fichier
    public function getUrlAttribute()
    {
        return Storage::url($this->chemin_fichier);
    }

    // Helper pour la taille formatée
    public function getTailleFormateeAttribute()
    {
        $bytes = $this->taille;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Helper pour l'icône du type de fichier
    public function getIconeAttribute()
    {
        $extensions = [
            'pdf' => '📄',
            'doc' => '📝',
            'docx' => '📝',
            'xls' => '📊',
            'xlsx' => '📊',
            'ppt' => '📽️',
            'pptx' => '📽️',
            'jpg' => '🖼️',
            'jpeg' => '🖼️',
            'png' => '🖼️',
            'zip' => '📦',
            'rar' => '📦',
        ];

        return $extensions[$this->type_fichier] ?? '📎';
    }
}
