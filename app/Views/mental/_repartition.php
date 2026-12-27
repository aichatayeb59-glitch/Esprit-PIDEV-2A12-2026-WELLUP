<?php $total = array_sum(array_column($repartition, 'nombre')); ?>
<div class="liste">
    <h3>Répartition des émotions (<?= $page === 'bilan' ? '30 derniers jours' : 'toutes les humeurs' ?>)</h3>
    <table>
        <tr><th>Émotion</th><th>Part</th><th>Nombre</th><th>Stress moyen</th></tr>
        <?php foreach ($repartition as $ligne): $part = round($ligne['nombre'] * 100 / $total); ?>
            <tr><td><span class="badge"><?= $e($ligne['emotion']) ?></span></td>
                <td class="part"><div class="barre" style="width: <?= $part ?>%"></div><?= $part ?> %</td>
                <td><?= (int) $ligne['nombre'] ?></td><td><?= $nombreFr($ligne['stress']) ?> / 10</td></tr>
        <?php endforeach; ?>
        <?php if (!$repartition): ?><tr><td colspan="4">Aucune humeur sur cette période.</td></tr><?php endif; ?>
    </table>
</div>
