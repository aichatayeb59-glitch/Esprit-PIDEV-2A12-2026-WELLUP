<div class="indicateurs">
    <div class="carte"><h3>Score de bien-être</h3>
        <p class="chiffre"><?= $score === null ? '—' : $score . ' <small>/ 100</small>' ?></p>
        <p><?= Bilan::niveau($score) ?>, sur les 7 derniers jours</p></div>
    <div class="carte"><h3>Tendance</h3>
        <p class="tendance"><?= $tendance ?></p>
        <p>Semaine précédente : <?= $scorePrecedent === null ? 'aucune donnée' : $scorePrecedent . ' / 100' ?></p></div>
</div>

<?php if ($derniereHumeur): ?>
    <div class="carte"><h3>Conseil pour vous</h3>
        <p>D'après votre dernière humeur : <span class="badge"><?= $e($derniereHumeur['emotion']) ?></span> du <?= $dateFr($derniereHumeur['date_humeur']) ?>, stress <?= (int) $derniereHumeur['niveau_stress'] ?>/10.</p>
        <ul><?php foreach (Bilan::conseils($derniereHumeur) as $conseil): ?><li><?= $conseil ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="carte"><h3>Stress moyen par jour (14 derniers jours)</h3>
    <!-- Une colonne par jour : sa hauteur est le stress en pourcentage (stress 8 = 80 %) -->
    <div class="graphique">
        <?php foreach ($stressJours as $date => $stress): ?>
            <div class="jour" title="<?= $dateFr($date) ?> : <?= $stress === null ? 'aucune humeur' : 'stress ' . $nombreFr($stress) . ' / 10' ?>">
                <div class="zone"><?php if ($stress !== null): ?><span><?= str_replace('.', ',', (string) $stress) ?></span><div class="barre <?= $stress >= Bilan::STRESS_ELEVE ? 'elevee' : '' ?>" style="height: <?= $stress * 10 ?>%"></div><?php endif; ?></div>
                <small><?= date('d/m', strtotime($date)) ?></small></div>
        <?php endforeach; ?>
    </div>
    <p class="legende">Échelle de 0 à 10. En rouge : stress élevé (<?= Bilan::STRESS_ELEVE ?> ou plus). Sans barre : aucune humeur ou stress à 0.</p></div>

<?php require __DIR__ . '/_repartition.php'; ?>
<!-- Métier avancé : bilan imprimable (le CSS @media print cache les menus et les boutons) -->
<button class="btn" onclick="window.print()">Imprimer / Enregistrer en PDF</button>
<p class="legende">Bilan du <?= date('d/m/Y') ?>. Ces résultats sont indicatifs et ne remplacent pas l'avis d'un professionnel de santé.</p>
