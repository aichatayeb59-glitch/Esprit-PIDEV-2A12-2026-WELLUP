<?php
require_once __DIR__ . '/Modele.php';

/** LES MÉTIERS AVANCÉS du module : le site analyse les humeurs et réagit tout seul. */
class Bilan extends Modele
{
    // Points de bien-être de chaque émotion, de 0 (très négative) à 100 (très positive)
    const POINTS = ['Joie' => 100, 'Calme' => 90, 'Fatigue' => 50, 'Tristesse' => 30, 'Anxiété' => 25, 'Colère' => 20];
    const STRESS_ELEVE = 7;          // à partir de 7/10, le stress est considéré comme élevé
    const HUMEURS_POUR_ALERTE = 3;   // nombre d'humeurs stressées de suite qui déclenche l'alerte
    const ECART_TENDANCE = 5;        // en dessous de 5 points d'écart, la tendance est « stable »

    /** Date d'il y a $jours jours (0 = aujourd'hui). */
    public static function ilYA(int $jours): string
    {
        return date('Y-m-d', strtotime("-$jours days"));
    }

    /**
     * Métier 1 : score de bien-être sur 100. Score d'une humeur = moitié émotion + moitié stress
     * (stress 0 = 100 points, stress 10 = 0). Score d'une période = moyenne. null s'il n'y a aucune humeur.
     */
    public function score(string $debut, string $fin): ?int
    {
        $humeurs = $this->requete('SELECT emotion, niveau_stress FROM humeur WHERE date_humeur BETWEEN ? AND ?',
            [$debut, $fin])->fetchAll();
        if (count($humeurs) === 0) { return null; }
        $total = 0;
        foreach ($humeurs as $humeur) {
            $pointsEmotion = self::POINTS[$humeur['emotion']] ?? 50;   // émotion inconnue : valeur neutre
            $pointsStress = 100 - $humeur['niveau_stress'] * 10;
            $total += ($pointsEmotion + $pointsStress) / 2;
        }
        return (int) round($total / count($humeurs));
    }

    public static function niveau(?int $score): string
    {
        if ($score === null) { return 'Aucune donnée'; }
        if ($score >= 70) { return 'Bon'; }
        return $score >= 45 ? 'Moyen' : 'Fragile';
    }

    /** Métier 2 : tendance (cette semaine comparée à la semaine précédente). */
    public static function tendance(?int $actuel, ?int $precedent): string
    {
        if ($actuel === null || $precedent === null) { return 'Pas assez de données pour comparer'; }
        $ecart = $actuel - $precedent;
        if ($ecart >= self::ECART_TENDANCE) { return "↗ En amélioration (+$ecart points)"; }
        if ($ecart <= -self::ECART_TENDANCE) { return "↘ En baisse ($ecart points)"; }
        return '→ Stable';
    }

    /** Métier 3 : alerte si les 3 dernières humeurs ont toutes un stress élevé et si la plus récente a moins de 7 jours. */
    public function alerteStress(): bool
    {
        $dernieres = $this->requete('SELECT date_humeur, niveau_stress FROM humeur
            ORDER BY date_humeur DESC, id_humeur DESC LIMIT ' . self::HUMEURS_POUR_ALERTE)->fetchAll();
        if (count($dernieres) < self::HUMEURS_POUR_ALERTE || $dernieres[0]['date_humeur'] < self::ilYA(6)) { return false; }
        foreach ($dernieres as $humeur) {
            if ($humeur['niveau_stress'] < self::STRESS_ELEVE) { return false; }
        }
        return true;
    }

    /** Métier 4 : conseil choisi selon l'émotion, plus un deuxième si le stress est élevé. */
    public static function conseils(array $humeur): array
    {
        $conseils = [
            'Joie' => 'Profitez de ce bon moment : notez dans votre journal ce qui vous a rendu heureux.',
            'Calme' => 'Gardez ce rythme : quelques minutes de lecture ou de marche entretiennent ce calme.',
            'Fatigue' => 'Reposez-vous : couchez-vous plus tôt ce soir et évitez les écrans avant de dormir.',
            'Tristesse' => 'Ne restez pas seul avec ce que vous ressentez : parlez à un proche ou écrivez-le dans votre journal.',
            'Anxiété' => 'Revenez au présent : nommez 5 choses que vous voyez et 4 choses que vous pouvez toucher.',
            'Colère' => 'Prenez du recul : éloignez-vous quelques minutes de la situation et marchez un peu.',
        ];
        $resultat = [$conseils[$humeur['emotion']] ?? "Prenez un moment pour vous aujourd'hui."];
        if ($humeur['niveau_stress'] >= self::STRESS_ELEVE) {
            $resultat[] = 'Votre stress est élevé : inspirez 4 secondes, expirez 6 secondes, pendant 5 minutes.';
        }
        return $resultat;
    }

    /** Métier 5 : stress moyen de chaque jour des 14 derniers jours (null si aucune humeur ce jour-là). */
    public function stressParJour(): array
    {
        $moyennes = $this->requete('SELECT date_humeur, AVG(niveau_stress) FROM humeur
            WHERE date_humeur BETWEEN ? AND ? GROUP BY date_humeur',
            [self::ilYA(13), self::ilYA(0)])->fetchAll(PDO::FETCH_KEY_PAIR);   // date => moyenne
        $jours = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = self::ilYA($i);
            $jours[$date] = isset($moyennes[$date]) ? round((float) $moyennes[$date], 1) : null;
        }
        return $jours;
    }

    /** Nombre d'humeurs et stress moyen de chaque émotion depuis une date. */
    public function repartition(string $debut): array
    {
        return $this->requete('SELECT emotion, COUNT(*) AS nombre, AVG(niveau_stress) AS stress FROM humeur
            WHERE date_humeur BETWEEN ? AND ? GROUP BY emotion ORDER BY nombre DESC, emotion',
            [$debut, self::ilYA(0)])->fetchAll();
    }

    /** Jour de la semaine où le stress moyen est le plus haut. WEEKDAY() : 0 = lundi ... 6 = dimanche. */
    public function jourLePlusStressant(): ?array
    {
        $noms = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        $ligne = $this->requete('SELECT WEEKDAY(date_humeur) AS jour, AVG(niveau_stress) AS stress FROM humeur
            GROUP BY jour ORDER BY stress DESC, jour LIMIT 1')->fetch();
        return $ligne ? ['jour' => $noms[$ligne['jour']], 'stress' => (float) $ligne['stress']] : null;
    }
}
