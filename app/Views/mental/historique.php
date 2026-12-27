<form class="carte filtre" method="get" action="index.php">
    <input type="hidden" name="page" value="historique">
    <select name="emotion" aria-label="Émotion"><option value="">Toutes les émotions</option>
        <?php foreach (Humeur::EMOTIONS as $emotion): ?><option <?= $emotion === $filtre ? 'selected' : '' ?>><?= $emotion ?></option><?php endforeach; ?>
    </select>
    <button class="btn">Filtrer</button>
    <span>Niveau moyen de stress : <b><?= $stressMoyen === null ? 'aucune donnée' : $nombreFr($stressMoyen) . ' / 10' ?></b></span>
</form>
<div class="liste">
    <h3>Historique émotionnel</h3>
    <table>
        <tr><th>Date</th><th>Émotion</th><th>Stress</th><th>Journal associé</th></tr>
        <?php foreach ($historique as $ligne): ?>
            <tr><td><?= $dateFr($ligne['date_humeur']) ?></td><td><span class="badge"><?= $e($ligne['emotion']) ?></span></td>
                <td><?= (int) $ligne['niveau_stress'] ?> / 10</td><td><?= $e($ligne['titre'] ?? 'Aucun journal') ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$historique): ?><tr><td colspan="4">Aucune humeur trouvée.</td></tr><?php endif; ?>
    </table>
</div>
