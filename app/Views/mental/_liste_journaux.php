<div class="liste">
    <h3>Liste des journaux avec leur humeur</h3>
    <table>
        <tr><th>Date</th><th>Titre</th><th>Commentaire</th><th>Humeur associée</th><th>Actions</th></tr>
        <?php foreach ($listeJournaux as $journal): ?>
            <tr><td><?= $dateFr($journal['date_journal']) ?></td><td><b><?= $e($journal['titre']) ?></b></td><td><?= nl2br($e($journal['commentaire'])) ?></td>
                <td><span class="badge"><?= $e($journal['emotion']) ?></span> du <?= $dateFr($journal['date_humeur']) ?>, stress <?= (int) $journal['niveau_stress'] ?>/10</td>
                <td><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>&amp;modifier_journal=<?= (int) $journal['id_journal'] ?>">Modifier</a>
                    <form method="post" action="index.php?page=<?= $page ?>" onsubmit="return confirmerSuppression('ce journal')">
                        <?= $champCsrf ?><input type="hidden" name="action" value="supprimer_journal"><input type="hidden" name="id_journal" value="<?= (int) $journal['id_journal'] ?>">
                        <button class="btn btn-supprimer">Supprimer</button></form></td></tr>
        <?php endforeach; ?>
        <?php if (!$listeJournaux): ?><tr><td colspan="5">Aucun journal enregistré.</td></tr><?php endif; ?>
    </table>
</div>
