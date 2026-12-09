<a class="back" href="details_abonnement.php?id=<?= (int)$offre['id'] ?>">← Retour aux détails</a>
<div class="two">
  <section class="panel">
    <h1>Récapitulatif</h1>
    <dl class="facts">
      <dt>Formule</dt><dd><?= ab_e($offre['nom']) ?></dd>
      <dt>Durée</dt><dd><?= (int)$offre['duree_jours'] ?> jours</dd>
      <dt>Total à payer</dt><dd><strong><?= (float)$offre['prix'] > 0 ? ab_e(ab_money($offre['prix'], $offre['devise'])) : 'Gratuit' ?></strong></dd>
    </dl>
    <ul class="perks"><?php foreach (Offre::avantages($offre) as $a): ?><li><?= ab_e($a) ?></li><?php endforeach; ?></ul>
  </section>

  <section class="panel">
    <h1>Paiement</h1>
    <form method="post" action="paiement.php">
      <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
      <input type="hidden" name="offre_id" value="<?= (int)$offre['id'] ?>">
      <?php if ((float)$offre['prix'] > 0): ?>
        <p>Le paiement se fait par transfert <strong>D17</strong> :</p>
        <ol class="steps">
          <li>Vous recevez le compte D17 destinataire et une référence.</li>
          <li>Vous envoyez le montant depuis votre application D17.</li>
          <li>Vous indiquez le numéro de transaction, puis l’administrateur confirme la réception.</li>
        </ol>
        <p class="note">Votre abonnement est activé uniquement après cette confirmation.</p>
        <button class="btn" type="submit">Continuer vers le paiement</button>
      <?php else: ?>
        <p>Cette formule est gratuite, aucun paiement n’est nécessaire.</p>
        <button class="btn" type="submit">Activer la formule</button>
      <?php endif; ?>
    </form>
  </section>
</div>
