<?php

namespace App\Services;

use App\Models\Test;

/**
 * Règle de notation des tests d'admission (utilisée par le vrai passage auditeur ET par la simulation admin).
 *
 *  - Bonne réponse     : + points de la question
 *  - Mauvaise réponse  : - PENALITE_MAUVAISE_REPONSE point (sur les points bruts)
 *  - Pas de réponse    : 0
 *  - Note finale       : points bruts ramenés sur 100 (peut être négative)
 */
class CalculScoreTest
{
    public const PENALITE_MAUVAISE_REPONSE = 1;
    public const NOTE_SUR = 100;

    /**
     * @param Test  $test  test chargé avec categories.questions.reponses
     * @param array $choix [question_id => reponse_id]
     */
    public static function calculer(Test $test, array $choix): array
    {
        $resultat = [
            'points' => 0,          // points bruts (pénalités incluses)
            'points_max' => 0,      // somme des points des questions
            'note' => 0,            // note sur 100
            'correctes' => 0,
            'fausses' => 0,
            'sans_reponse' => 0,
            'total_questions' => 0,
            'categories' => [],     // [categorie_id => [nom, points, points_max, note]]
            'questions' => [],      // [question_id => [reponse_id, points, statut]]
        ];

        foreach ($test->categories as $categorie) {
            $cat = ['nom' => $categorie->nom, 'points' => 0, 'points_max' => 0];

            foreach ($categorie->questions as $question) {
                // On n'accepte qu'une réponse qui appartient bien à la question
                $reponse = isset($choix[$question->id])
                    ? $question->reponses->firstWhere('id', (int) $choix[$question->id])
                    : null;

                if (!$reponse) {
                    $statut = 'sans_reponse';
                    $points = 0;
                    $resultat['sans_reponse']++;
                } elseif ($reponse->est_correcte) {
                    $statut = 'correcte';
                    $points = (float) $question->score;
                    $resultat['correctes']++;
                } else {
                    $statut = 'fausse';
                    $points = -self::PENALITE_MAUVAISE_REPONSE;
                    $resultat['fausses']++;
                }

                $cat['points'] += $points;
                $cat['points_max'] += (float) $question->score;
                $resultat['total_questions']++;
                $resultat['questions'][$question->id] = [
                    'reponse_id' => $reponse?->id,
                    'points' => $points,
                    'statut' => $statut,
                ];
            }

            $cat['note'] = self::surCent($cat['points'], $cat['points_max']);
            $resultat['points'] += $cat['points'];
            $resultat['points_max'] += $cat['points_max'];
            $resultat['categories'][$categorie->id] = $cat;
        }

        $resultat['note'] = self::surCent($resultat['points'], $resultat['points_max']);

        return $resultat;
    }

    public static function surCent(float $points, float $max): float
    {
        return $max > 0 ? round($points * self::NOTE_SUR / $max, 2) : 0;
    }
}
