<?php
/**
 * Assistant « Conseils IA » (chatbot SIMULÉ, sans API externe).
 *
 * Il comprend le message par mots-clés, puis répond avec les conseils et astuces
 * de la base de données. Aucune requête SQL ici : le contrôleur lui donne les données,
 * ce qui permet de le tester seul et de le remplacer plus tard par une vraie API IA.
 *
 * RÈGLE MÉTIER 5 : au maximum 3 conseils par réponse.
 */
class AssistantIA
{
    public const MAX_CONSEILS = 3;

    /** Mots-clés (sans accents, minuscules) par catégorie normalisée. */
    /** Signaux d'urgence : l'assistant redirige vers un professionnel (règle 9). */
    private const MOTS_URGENCE = ['douleur thoracique', 'douleur poitrine', 'mal a la poitrine', 'malaise', 'evanou', 'suicid', 'me faire du mal', 'envie de mourir', 'saignement', 'urgence'];

    /** Mots trop courants, ignorés dans le calcul de pertinence. */
    private const MOTS_VIDES = ['avec', 'pour', 'dans', 'mais', 'sans', 'plus', 'tres', 'vous', 'nous', 'suis', 'veux', 'voudrais', 'comment', 'quel', 'quelle', 'bien', 'faire', 'avoir', 'aussi', 'cette', 'minutes'];

    private const MOTS_CLES = [
        'sommeil'           => ['dorm', 'dors', 'sommeil', 'insomn', 'fatigu', 'couch', 'nuit', 'reveil', 'sieste', 'نوم'],
        'alimentation'      => ['manger', 'aliment', 'repas', 'fruit', 'legume', 'regime', 'nourri', 'faim', 'diet', 'grignot', 'اكل', 'أكل'],
        'activite physique' => ['sport', 'march', 'cour', 'bouger', 'activite', 'exercice', 'muscu', 'gym', 'sedentaire', 'رياضة'],
        'stress & mental'   => ['stress', 'anxi', 'calme', 'respir', 'mental', 'angoiss', 'nerv', 'detent', 'relax', 'moral', 'توتر'],
        'hydratation'       => ['eau', 'boire', 'boisson', 'hydrat', 'soif', 'ماء'],
        'general'           => ['general', 'bien-etre', 'bien etre', 'sante'],
    ];

    /**
     * @param string $message     texte de l'utilisateur
     * @param array  $etat        mémoire de la conversation ['cat' => int, 'offset' => int, 'conseil' => int]
     * @param array  $categories  [['id'=>..,'nom'=>..], ...]
     * @param array  $conseils    tous les conseils (avec 'categorie' = nom de la catégorie)
     * @param array  $astuces     astuces groupées par conseil : [conseil_id => [astuce, ...]]
     * @return array ['reponse' => [text, cards, chips], 'etat' => nouvel état]
     */
    public static function repondre(string $message, array $etat, array $categories, array $conseils, array $astuces): array
    {
        $etat += ['cat' => 0, 'conseil' => 0, 'vus' => [], 'minutes' => null];
        $m = self::normaliser($message);
        $chips = array_map(fn($c) => $c['nom'], $categories);

        // RÈGLE MÉTIER 9 (sécurité) : en cas de signal médical grave, l'assistant ne donne pas de conseil bien-être.
        if (self::contient($m, self::MOTS_URGENCE)) {
            return self::fin([
                'text'  => "Ce que vous décrivez peut être sérieux. Je ne suis pas un professionnel de santé : contactez un médecin ou les urgences (SAMU : 190 en Tunisie) sans attendre. Vous pouvez aussi en parler à une personne de confiance.",
                'cards' => [], 'chips' => ['Autre sujet'],
            ], $etat);
        }

        // RÈGLE MÉTIER 8 : le temps disponible est mémorisé et utilisé pour classer les conseils.
        if (preg_match('/(\d{1,3})\s*(min|minutes)/', $m, $tm) && (int)$tm[1] > 0) {
            $etat['minutes'] = (int)$tm[1];
        }

        // 1. Salutation
        if (self::contient($m, ['bonjour', 'salut', 'bonsoir', 'hello', 'coucou', 'salam', 'اهلا', 'سلام'])) {
            return self::fin(self::texte("Bonjour ! Je suis l'assistant bien-être WELLUP. Sur quel sujet voulez-vous des conseils ?", $chips), $etat);
        }
        // 2. Remerciement
        if (self::contient($m, ['merci', 'thanks', 'شكرا'])) {
            return self::fin(self::texte("Avec plaisir ! N'hésitez pas si vous voulez un autre conseil.", $chips), $etat);
        }
        // 3. Aide
        if (self::contient($m, ['aide', 'help', 'comment ca marche', 'que sais-tu', 'que peux'])) {
            return self::fin(self::texte("Dites-moi votre objectif (sommeil, alimentation, sport, stress, hydratation…) et je vous propose des conseils. Écrivez « autre » pour en voir d'autres, « astuces » pour les astuces pratiques, ou « j'ai 10 minutes » pour des astuces rapides.", $chips), $etat);
        }

        // 3b. Changer de sujet
        if (self::contient($m, ['autre sujet', 'changer de sujet', 'nouveau sujet'])) {
            $etat['cat'] = 0;
            $etat['catNom'] = '';
            $etat['conseil'] = 0;
            return self::fin(self::texte('Bien sûr, sur quel sujet voulez-vous des conseils ?', $chips), $etat);
        }

        // 4. Sujet détecté dans le message (sinon on garde le sujet précédent)
        $catDetectee = self::detecterCategorie($m, $categories);
        if ($catDetectee !== null) {
            $etat['cat'] = $catDetectee['id'];
            $etat['conseil'] = 0;
            $nouveauSujet = true;
        } else {
            $nouveauSujet = false;
        }
        $cat = self::trouverCategorie($categories, $etat['cat']);
        $etat['catNom'] = $cat['nom'] ?? '';

        // 5. Astuces rapides : « j'ai 10 minutes »
        if (!$nouveauSujet && preg_match('/(\d{1,3})\s*(min|minutes)/', $m, $mm)) {
            $limite = (int)$mm[1];
            $liste = [];
            foreach ($astuces as $conseilId => $groupe) {
                foreach ($groupe as $a) {
                    if ($a['duree_minutes'] !== null && (int)$a['duree_minutes'] <= $limite
                        && ($cat === null || self::conseilDansCategorie($conseils, (int)$conseilId, $cat['nom']))) {
                        $liste[] = $a;
                    }
                }
            }
            $liste = array_slice($liste, 0, self::MAX_CONSEILS);
            if (!$liste) {
                return self::fin(self::texte("Je n'ai pas d'astuce de {$limite} minutes ou moins pour ce sujet.", $chips), $etat);
            }
            $cards = array_map(fn($a) => [
                'titre' => $a['titre'], 'texte' => $a['description'],
                'categorie' => 'Astuce · ' . $a['duree_minutes'] . ' min', 'astuces' => [],
            ], $liste);
            return self::fin(['text' => "Voici des astuces réalisables en {$limite} minutes ou moins :", 'cards' => $cards, 'chips' => ['Autre sujet']], $etat);
        }

        // 6. Demande d'astuces
        if (self::contient($m, ['astuce', 'pratique', 'concret', 'tips', 'comment faire'])) {
            if ($etat['conseil'] > 0 && !empty($astuces[$etat['conseil']])) {
                return self::fin(self::cartesAstuces($astuces[$etat['conseil']], 'Voici les astuces associées :'), $etat);
            }
            if ($cat !== null) {
                $liste = [];
                foreach ($astuces as $conseilId => $groupe) {
                    if (self::conseilDansCategorie($conseils, (int)$conseilId, $cat['nom'])) {
                        $liste = array_merge($liste, $groupe);
                    }
                }
                if ($liste) {
                    return self::fin(self::cartesAstuces(array_slice($liste, 0, self::MAX_CONSEILS), 'Astuces pour « ' . $cat['nom'] . ' » :'), $etat);
                }
            }
            return self::fin(self::texte("Pas encore d'astuce pour ce sujet. Choisissez un sujet pour commencer.", $chips), $etat);
        }

        // 7. « autre / encore » : on propose d'autres conseils (jamais ceux déjà donnés)
        $veutPlus = self::contient($m, ['autre', 'encore', 'suivant', 'plus', 'davantage']);
        if ($cat === null || (!$nouveauSujet && !$veutPlus)) {
            return self::fin(self::texte("Je n'ai pas bien compris. Choisissez un sujet ci-dessous ou écrivez « aide ».", $chips), $etat);
        }

        // 8. Classement par pertinence (RÈGLES MÉTIER 5, 7 et 8)
        $candidats = array_values(array_filter($conseils, fn($c) => (int)$c['categorie_id'] === (int)$cat['id']));
        $nonVus = array_values(array_filter($candidats, fn($c) => !in_array((int)$c['id'], $etat['vus'], true)));  // règle 7
        if (!$nonVus) {
            if ($candidats && $veutPlus) {
                $etat['vus'] = array_values(array_diff($etat['vus'], array_map(fn($c) => (int)$c['id'], $candidats)));
                return self::fin(self::texte("Je vous ai déjà donné tous mes conseils pour « {$cat['nom']} ». Choisissez un autre sujet.", $chips), $etat);
            }
            return self::fin(self::texte("Je n'ai pas encore de conseil pour « {$cat['nom']} ». Choisissez un autre sujet.", $chips), $etat);
        }

        $mots = self::motsSignificatifs($m);
        $scores = [];
        foreach ($nonVus as $i => $c) {
            [$score, $raisons] = self::noter($c, $mots, $astuces[(int)$c['id']] ?? [], $etat['minutes']);
            $scores[$i] = ['score' => $score, 'raisons' => $raisons, 'conseil' => $c];
        }
        usort($scores, fn($x, $y) => $y['score'] <=> $x['score']);
        $top = array_slice($scores, 0, self::MAX_CONSEILS);                                                        // règle 5

        $cards = [];
        foreach ($top as $t) {
            $c = $t['conseil'];
            $etat['vus'][] = (int)$c['id'];
            $cards[] = [
                'titre' => $c['titre'], 'texte' => $c['contenu'], 'categorie' => $cat['nom'],
                'pourquoi' => $t['raisons'] ? 'Pourquoi : ' . implode(' ; ', $t['raisons']) : 'Pourquoi : conseil de la catégorie ' . $cat['nom'],
                'astuces' => array_map(fn($a) => ['titre' => $a['titre'], 'description' => $a['description'], 'duree' => $a['duree_minutes']],
                    self::astuceCompatibles($astuces[(int)$c['id']] ?? [], $etat['minutes'])),
            ];
        }
        $etat['conseil'] = (int)$top[0]['conseil']['id'];
        $reste = count($nonVus) > count($top);
        $intro = $nouveauSujet ? "Voici mes conseils pour « {$cat['nom']} » :" : "Voici d'autres conseils pour « {$cat['nom']} » :";
        $chipsFin = array_merge($reste ? ['Autre'] : [], ['Astuces', 'Autre sujet']);
        return self::fin(['text' => $intro, 'cards' => $cards, 'chips' => $chipsFin], $etat);
    }

    /* ---------- Règles métier avancées : pertinence ---------- */

    /**
     * Calcule le score de pertinence d'un conseil pour ce message.
     *  +3 par mot du message retrouvé dans le titre ou le contenu
     *  +2 si au moins une astuce tient dans le temps disponible (règle 8)
     *  +1 si le conseil a des astuces (plus concret)
     * Retourne [score, raisons] : les raisons expliquent le choix à l'utilisateur.
     */
    private static function noter(array $conseil, array $mots, array $astuces, ?int $minutes): array
    {
        $score = 0;
        $raisons = [];
        $texte = self::normaliser($conseil['titre'] . ' ' . $conseil['contenu']);
        $trouves = [];
        foreach ($mots as $mot) {
            if (mb_strpos($texte, $mot) !== false) {
                $trouves[] = $mot;
                $score += 3;
            }
        }
        if ($trouves) {
            $raisons[] = 'correspond à « ' . implode(', ', array_slice($trouves, 0, 3)) . ' »';
        }
        if ($minutes !== null && self::astuceCompatibles($astuces, $minutes)) {
            $score += 2;
            $raisons[] = "contient une astuce de {$minutes} min ou moins";
        }
        if ($astuces) {
            $score += 1;
        }
        return [$score, $raisons];
    }

    /** Astuces dont la durée tient dans le temps disponible (durée vide = toujours acceptée). */
    private static function astuceCompatibles(array $astuces, ?int $minutes): array
    {
        if ($minutes === null) {
            return $astuces;
        }
        return array_values(array_filter($astuces, fn($a) => $a['duree_minutes'] === null || (int)$a['duree_minutes'] <= $minutes));
    }

    /** Mots du message utiles pour le calcul (≥ 4 lettres, sans mots vides). */
    private static function motsSignificatifs(string $m): array
    {
        $mots = preg_split('/[^a-z0-9\x{0600}-\x{06FF}]+/u', $m, -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique(array_filter($mots, fn($w) => mb_strlen($w) >= 4 && !in_array($w, self::MOTS_VIDES, true))));
    }

    /* ---------- Outils internes ---------- */

    /** Minuscules + suppression des accents. */
    public static function normaliser(string $s): string
    {
        $s = mb_strtolower(trim($s), 'UTF-8');
        return strtr($s, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c', '’' => "'",
        ]);
    }

    private static function contient(string $texte, array $mots): bool
    {
        foreach ($mots as $mot) {
            // Mots courts latins : mot entier seulement (évite « eau » dans « beau »).
            if (preg_match('/^[a-z]{1,4}$/', $mot)) {
                if (preg_match('/\b' . $mot . '\b/u', $texte)) {
                    return true;
                }
            } elseif (mb_strpos($texte, $mot) !== false) {
                return true;
            }
        }
        return false;
    }

    private static function detecterCategorie(string $m, array $categories): ?array
    {
        foreach ($categories as $cat) {
            $cle = self::normaliser($cat['nom']);
            if (mb_strpos($m, $cle) !== false) {
                return $cat;
            }
            if (isset(self::MOTS_CLES[$cle]) && self::contient($m, self::MOTS_CLES[$cle])) {
                return $cat;
            }
        }
        return null;
    }

    private static function trouverCategorie(array $categories, int $id): ?array
    {
        foreach ($categories as $c) {
            if ((int)$c['id'] === $id) {
                return $c;
            }
        }
        return null;
    }

    private static function conseilDansCategorie(array $conseils, int $conseilId, string $catNom): bool
    {
        foreach ($conseils as $c) {
            if ((int)$c['id'] === $conseilId) {
                return $c['categorie'] === $catNom;
            }
        }
        return false;
    }

    private static function cartesAstuces(array $liste, string $intro): array
    {
        $cards = array_map(fn($a) => [
            'titre' => $a['titre'], 'texte' => $a['description'],
            'categorie' => $a['duree_minutes'] ? 'Astuce · ' . $a['duree_minutes'] . ' min' : 'Astuce', 'astuces' => [],
        ], $liste);
        return ['text' => $intro, 'cards' => $cards, 'chips' => ['Autre sujet']];
    }

    private static function texte(string $t, array $chips): array
    {
        return ['text' => $t, 'cards' => [], 'chips' => $chips];
    }

    /** Ajoute au message le « profil » mémorisé (sujet, temps, conseils déjà vus). */
    private static function fin(array $reponse, array $etat): array
    {
        $profil = [];
        if (!empty($etat['catNom'])) {
            $profil[] = 'Sujet : ' . $etat['catNom'];
        }
        if (!empty($etat['minutes'])) {
            $profil[] = 'Temps : ' . $etat['minutes'] . ' min';
        }
        if (!empty($etat['vus'])) {
            $profil[] = 'Conseils donnés : ' . count($etat['vus']);
        }
        $reponse['profil'] = implode(' · ', $profil);
        return ['reponse' => $reponse, 'etat' => $etat];
    }
}
