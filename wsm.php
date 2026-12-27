<?php
/**
 * MODULE DE DÉCISION : MODÈLE DE LA SOMME PONDÉRÉE (Weighted Sum Model)
 *
 * @param array $specs  alternatives (spécialités) : id, code, name
 * @param array $crit   critères : id, name, type ('max' ou 'min'), weight
 * @param array $v      notes de l'étudiant : $v[id_spécialité][id_critère] (1 à 10)
 * @return array        'res'  = spécialités avec leur score, triées (meilleure en premier)
 *                      'norm' = valeurs normalisées r(i,j)
 *                      'ties' = scores identiques (égalités)
 */
function calculerWSM(array $specs, array $crit, array $v): array
{
    // ÉTAPE 1 : valeur de référence de chaque critère
    //   critère à maximiser -> la plus grande note de la colonne
    //   critère à minimiser -> la plus petite note de la colonne
    $ref = [];
    foreach ($crit as $c) {
        $colonne = [];
        foreach ($specs as $sp) {
            $colonne[] = $v[$sp['id']][$c['id']];
        }
        $ref[$c['id']] = ($c['type'] === 'max') ? max($colonne) : min($colonne);
    }

    // ÉTAPE 2 : normalisation puis somme pondérée  S(i) = Σ w(j) × r(i,j)
    $res = [];
    $norm = [];
    foreach ($specs as $sp) {
        $score = 0;
        foreach ($crit as $c) {
            $x = $v[$sp['id']][$c['id']];                       // note saisie
            if ($c['type'] === 'max') {
                $r = $x / $ref[$c['id']];                       // maximiser : x / max
            } else {
                $r = $ref[$c['id']] / $x;                       // minimiser : min / x
            }
            $norm[$sp['id']][$c['id']] = $r;                    // gardé pour l'affichage du détail
            $score += $c['weight'] * $r;                        // poids × valeur normalisée
        }
        $res[] = $sp + ['score' => $score];
    }

    // ÉTAPE 3 : classement par score décroissant (la première est recommandée)
    usort($res, fn($a, $b) => $b['score'] <=> $a['score']);

    // DÉTECTION DES ÉGALITÉS : scores identiques (arrondis à 6 décimales)
    $compte = array_count_values(array_map(fn($r) => number_format($r['score'], 6), $res));
    $ties = [];
    foreach ($compte as $score => $n) {
        if ($n > 1) $ties[] = (string)$score;
    }

    return ['res' => $res, 'norm' => $norm, 'ties' => $ties];
}
