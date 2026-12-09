<?php $declare = !empty($p['declared_at']); ?>
<section class="panel result result-<?= ab_e($p['statut']) ?>">
  <?php if ($p['statut'] === 'reussi'): ?>
    <h1>Paiement confirmé</h1>
    <p>L’administrateur a confirmé la réception. Votre abonnement <strong><?= ab_e($p['offre_nom']) ?></strong> est actif.</p>
  <?php elseif ($p['statut'] === 'echoue'): ?>
    <h1>Paiement non validé</h1>
    <p>Votre abonnement n’a pas été activé.<?= $p['motif_rejet'] ? ' Motif : ' . ab_e($p['motif_rejet']) . '.' : '' ?></p>
  <?php elseif ($declare): ?>
    <h1>Vérification en cours</h1>
    <p>Nous avons bien reçu votre déclaration. L’administrateur vérifie le transfert et confirmera votre paiement.</p>
  <?php else: ?>
    <h1>Effectuez votre transfert D17</h1>
    <?php if ($p['compte_numero']): ?>
      <ol class="steps">
        <li>Ouvrez D17 et envoyez <strong><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></strong> à ce compte :
          <div class="account">
            <strong><?= ab_e($p['compte_titulaire']) ?></strong>
            <span class="mono"><?= ab_e($p['compte_numero']) ?></span>
            <small><?= ab_e($p['compte_libelle']) ?></small>
          </div>
        </li>
        <li>Si D17 propose un motif ou un message, écrivez : <span class="mono"><?= ab_e($p['reference']) ?></span></li>
        <li>Revenez ici et indiquez le numéro de transaction affiché par D17.</li>
      </ol>
    <?php endif; ?>
  <?php endif; ?>

  <dl class="facts">
    <dt>Référence</dt><dd class="mono"><?= ab_e($p['reference']) ?></dd>
    <dt>Formule</dt><dd><?= ab_e($p['offre_nom']) ?></dd>
    <dt>Montant</dt><dd><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></dd>
    <dt>Statut</dt><dd><span class="badge b-<?= ab_e($p['statut']) ?>"><?= ab_e(ab_paiementEtat($p)) ?></span></dd>
    <?php if ($declare): ?>
      <dt>Transaction D17</dt><dd class="mono"><?= ab_e($p['ref_d17']) ?></dd>
      <dt>Votre numéro D17</dt><dd class="mono"><?= ab_e($p['expediteur']) ?></dd>
    <?php endif; ?>
  </dl>

  <?php if ($p['statut'] === 'en_attente' && !$declare): ?>
    <form id="form-declaration" method="post" action="confirmation_paiement.php?ref=<?= urlencode($p['reference']) ?>">
      <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
      <div class="row">
        <label>Numéro de transaction D17<input name="ref_d17" required minlength="6" maxlength="40" autocomplete="off"></label>
        <label>Votre numéro D17 (8 chiffres)<input name="expediteur" required inputmode="numeric" pattern="\d{8}" maxlength="8" autocomplete="off"></label>
      </div>
      <button class="btn" type="submit">J’ai effectué le transfert</button>
    </form>
  <?php elseif ($p['statut'] === 'reussi'): ?>
    <a class="btn" href="mon_abonnement.php">Voir mon abonnement</a>
    <a class="btn btn-ghost" href="facture.php?ref=<?= urlencode($p['reference']) ?>" target="_blank">Voir la facture</a>
  <?php elseif ($p['statut'] === 'echoue'): ?>
    <a class="btn" href="paiement.php?offre_id=<?= (int)$p['offre_id'] ?>">Recommencer</a>
  <?php else: ?>
    <a class="btn btn-ghost" href="historique_paiements.php">Voir mes paiements</a>
  <?php endif; ?>
</section>
