<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

class VueHelper
{
    public static function getVuesDisponibles(): array
    {
        $path = resource_path('views/dashboard/pages');

        if (!File::exists($path)) {
            return [];
        }

        $vues = [];

        foreach (File::files($path) as $file) {
            $nom = $file->getFilenameWithoutExtension();
            $nom = str_replace('.blade', '', $nom);

            if (str_starts_with($nom, 'evenement_')) {
                $vues[] = $nom;
            }
        }

        sort($vues);

        return $vues;
    }
}