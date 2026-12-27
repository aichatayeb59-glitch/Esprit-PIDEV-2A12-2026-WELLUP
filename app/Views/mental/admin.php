<p class="carte bandeau"><b><?= count($listeHumeurs) ?></b> humeurs et <b><?= count($listeJournaux) ?></b> journaux enregistrés.
    <?php if ($jourStressant): ?><br>Stress moyen : <b><?= $nombreFr($stressMoyen) ?> / 10</b>. Jour le plus stressant : <b><?= $jourStressant['jour'] ?></b> (<?= $nombreFr($jourStressant['stress']) ?> / 10 en moyenne).<?php endif; ?></p>
<?php
require __DIR__ . '/_repartition.php';
require __DIR__ . '/_form_humeur.php';
require __DIR__ . '/_liste_humeurs.php';
require __DIR__ . '/_form_journal.php';
require __DIR__ . '/_liste_journaux.php';
