<h1>Choisissez votre formule</h1>
<?php if (!$offres): ?>
  <p class="empty">Aucune offre n’est disponible pour le moment.</p>
<?php else: ?>
<div class="grid">
  <?php foreach ($offres as $o): ?>
    <article class="card">
      <h2><?= ab_e($o['nom']) ?></h2>
      <p class="muted"><?= ab_e($o['description']) ?></p>
      <p class="price"><?= (float)$o['prix'] > 0 ? ab_e(ab_money($o['prix'], $o['devise'])) : 'Gratuit' ?>
        <small>/ <?= (int)$o['duree_jours'] ?> jours</small></p>
      <ul class="perks">
        <?php foreach (Offre::avantages($o) as $a): ?><li><?= ab_e($a) ?></li><?php endforeach; ?>
      </ul>
      <a class="btn" href="details_abonnement.php?id=<?= (int)$o['id'] ?>">Voir les détails</a>
    </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
