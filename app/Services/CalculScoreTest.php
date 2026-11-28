<?php

namespace App\Services;

use App\Models\Test;

/**
 * Règle de notation des tests d'admission (utilisée par le vrai passage auditeur ET par la simulation admin).
 *
 *  - Bonne réponse     : + points de la question
 *  - Mauvaise réponse  : - PENALITE_MAUVAISE_REPONSE point (sur les points bruts)
 *  - Choix multiple    : chaque bonne réponse cochée = points / nb de bonnes réponses,
 *                        chaque fausse cochée = - PENALITE_MAUVAISE_REPONSE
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
            'partielles' => 0,      // choix multiple : une partie seulement des bonnes réponses
            'fausses' => 0,
            'penalites' => 0,       // total des points retirés
            'sans_reponse' => 0,
            'total_questions' => 0,
            'categories' => [],     // [categorie_id => [nom, points, points_max, note]]
            'questions' => [],      // [question_id => [reponse_id, points, statut]]
        ];

        foreach ($test->categories as $categorie) {
            $cat = ['nom' => $categorie->nom, 'points' => 0, 'points_max' => 0];

            foreach ($categorie->questions as $question) {
                $q = $question->type === 'qcm_multiple'
                    ? self::noterChoixMultiple($question, $choix[$question->id] ?? [])
                    : self::noterChoixUnique($question, $choix[$question->id] ?? null);

                $resultat[$q['statut'] === 'sans_reponse' ? 'sans_reponse' : ($q['statut'] === 'correcte' ? 'correctes' : ($q['statut'] === 'partielle' ? 'partielles' : 'fausses'))]++;
                $resultat['penalites'] += $q['penalite'];

                $cat['points'] += $q['points'];
                $cat['points_max'] += (float) $question->score;
                $resultat['total_questions']++;
                $resultat['questions'][$question->id] = $q;
            }

            $cat['note'] = self::surCent($cat['points'], $cat['points_max']);
            $resultat['points'] += $cat['points'];
            $resultat['points_max'] += $cat['points_max'];
            $resultat['categories'][$categorie->id] = $cat;
        }

        $resultat['note'] = self::surCent($resultat['points'], $resultat['points_max']);

        return $resultat;
    }

    /**
     * Choix unique / vrai-faux : points de la question si correcte, -1 si fausse.
     */
    private static function noterChoixUnique($question, $choix): array
    {
        $id = is_array($choix) ? reset($choix) : $choix;
        // On n'accepte qu'une réponse qui appartient bien à la question
        $reponse = $id !== null && $id !== false && $id !== ''
            ? $question->reponses->firstWhere('id', (int) $id)
            : null;

        if (!$reponse) {
            return ['reponse_ids' => [], 'points' => 0, 'penalite' => 0, 'statut' => 'sans_reponse'];
        }
        if ($reponse->est_correcte) {
            return ['reponse_ids' => [$reponse->id], 'points' => (float) $question->score, 'penalite' => 0, 'statut' => 'correcte'];
        }
        return [
            'reponse_ids' => [$reponse->id],
            'points' => -self::PENALITE_MAUVAISE_REPONSE,
            'penalite' => self::PENALITE_MAUVAISE_REPONSE,
            'statut' => 'fausse',
        ];
    }

    /**
     * Choix multiple, points partiels : chaque bonne réponse cochée rapporte
     * (points de la question / nombre de bonnes réponses), chaque fausse cochée retire 1 point.
     */
    private static function noterChoixMultiple($question, $choix): array
    {
        $ids = collect((array) $choix)->map(fn ($id) => (int) $id)->unique();
        $cochees = $question->reponses->whereIn('id', $ids->all());

        if ($cochees->isEmpty()) {
            return ['reponse_ids' => [], 'points' => 0, 'penalite' => 0, 'statut' => 'sans_reponse'];
        }

        $nbBonnes = $question->reponses->where('est_correcte', true)->count();
        $bonnesCochees = $cochees->where('est_correcte', true)->count();
        $faussesCochees = $cochees->count() - $bonnesCochees;

        $gain = $nbBonnes > 0 ? (float) $question->score * $bonnesCochees / $nbBonnes : 0;
        $penalite = $faussesCochees * self::PENALITE_MAUVAISE_REPONSE;

        if ($bonnesCochees === $nbBonnes && $faussesCochees === 0) {
            $statut = 'correcte';
        } elseif ($bonnesCochees > 0) {
            $statut = 'partielle';
        } else {
            $statut = 'fausse';
        }

        return [
            'reponse_ids' => $cochees->pluck('id')->values()->all(),
            'points' => round($gain - $penalite, 2),
            'penalite' => $penalite,
            'statut' => $statut,
        ];
    }

    public static function surCent(float $points, float $max): float
    {
        return $max > 0 ? round($points * self::NOTE_SUR / $max, 2) : 0;
    }
}
