<h1>Mon abonnement</h1>
<?php if (!$ab): ?>
  <section class="panel"><p class="empty">Vous n’avez pas d’abonnement actif.</p>
    <a class="btn" href="abonnements.php">Découvrir les offres</a></section>
<?php else: ?>
  <section class="panel">
    <h2><?= ab_e($ab['offre_nom']) ?> <span class="badge b-<?= ab_e($ab['statut']) ?>"><?= ab_e(ab_statutLabel($ab['statut'])) ?></span></h2>
    <dl class="facts">
      <dt>Début</dt><dd><?= ab_e(ab_dateFr($ab['date_debut'])) ?></dd>
      <dt>Expiration</dt><dd><?= ab_e(ab_dateFr($ab['date_fin'])) ?></dd>
    </dl>
    <ul class="perks"><?php foreach (Offre::avantages($ab) as $a): ?><li><?= ab_e($a) ?></li><?php endforeach; ?></ul>
    <?php if ($ab['statut'] === 'annulation_demandee'): ?>
      <p class="note">Annulation demandée : aucun renouvellement, accès conservé jusqu’au <?= ab_e(ab_dateFr($ab['date_fin'])) ?>.</p>
    <?php endif; ?>
    <div class="actions">
      <a class="btn" href="paiement.php?offre_id=<?= (int)$ab['offre_id'] ?>">Renouveler</a>
      <a class="btn btn-ghost" href="abonnements.php">Changer de formule</a>
      <?php if ($ab['statut'] === 'actif'): ?>
        <form method="post" action="mon_abonnement.php" onsubmit="return confirm('Demander l’annulation de cet abonnement ?');">
          <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
          <input type="hidden" name="abonnement_id" value="<?= (int)$ab['id'] ?>">
          <button class="btn btn-danger" type="submit">Demander l’annulation</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>
