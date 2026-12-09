<a class="back" href="abonnements.php">← Retour aux offres</a>
<section class="panel">
  <h1><?= ab_e($offre['nom']) ?></h1>
  <p><?= ab_e($offre['description']) ?></p>
  <dl class="facts">
    <dt>Prix</dt><dd><?= (float)$offre['prix'] > 0 ? ab_e(ab_money($offre['prix'], $offre['devise'])) : 'Gratuit' ?></dd>
    <dt>Durée</dt><dd><?= (int)$offre['duree_jours'] ?> jours</dd>
  </dl>
  <h2>Avantages inclus</h2>
  <ul class="perks"><?php foreach (Offre::avantages($offre) as $a): ?><li><?= ab_e($a) ?></li><?php endforeach; ?></ul>
  <a class="btn" href="paiement.php?offre_id=<?= (int)$offre['id'] ?>">Choisir cette formule</a>
</section>
