<div class="liste">
    <h3>Liste des humeurs</h3>
    <table>
        <tr><th>Date</th><th>Émotion</th><th>Stress</th><th>Actions</th></tr>
        <?php foreach ($listeHumeurs as $humeur): ?>
            <tr><td><?= $dateFr($humeur['date_humeur']) ?></td><td><span class="badge"><?= $e($humeur['emotion']) ?></span></td><td><?= (int) $humeur['niveau_stress'] ?> / 10</td>
                <td><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>&amp;modifier_humeur=<?= (int) $humeur['id_humeur'] ?>">Modifier</a>
                    <form method="post" action="index.php?page=<?= $page ?>" onsubmit="return confirmerSuppression('cette humeur et ses journaux')">
                        <?= $champCsrf ?><input type="hidden" name="action" value="supprimer_humeur"><input type="hidden" name="id_humeur" value="<?= (int) $humeur['id_humeur'] ?>">
                        <button class="btn btn-supprimer">Supprimer</button></form></td></tr>
        <?php endforeach; ?>
        <?php if (!$listeHumeurs): ?><tr><td colspan="4">Aucune humeur enregistrée.</td></tr><?php endif; ?>
    </table>
</div>
