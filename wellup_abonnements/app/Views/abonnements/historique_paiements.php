<h1>Historique des paiements</h1>
<?php if (!$paiements): ?>
  <p class="empty">Aucun paiement pour le moment.</p>
<?php else: ?>
<div class="scroll"><table>
  <thead><tr><th>Date</th><th>Formule</th><th>Montant</th><th>Statut</th><th>Référence</th><th>Facture</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($paiements as $p): ?>
    <tr>
      <td><?= ab_e(ab_dateFr($p['created_at'])) ?></td>
      <td><?= ab_e($p['offre_nom']) ?></td>
      <td><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></td>
      <td><span class="badge b-<?= ab_e($p['statut']) ?>"><?= ab_e(ab_paiementEtat($p)) ?></span></td>
      <td><a href="confirmation_paiement.php?ref=<?= urlencode($p['reference']) ?>"><?= ab_e($p['reference']) ?></a></td>
      <td><?php if ($p['statut'] === 'reussi'): ?><a href="facture.php?ref=<?= urlencode($p['reference']) ?>" target="_blank">Facture</a><?php else: ?>—<?php endif; ?></td>
      <td>
        <?php if ($p['statut'] === 'en_attente' && empty($p['declared_at'])): ?>
          <form method="post" action="historique_paiements.php" onsubmit="return confirm('Annuler cette demande ?');">
            <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
            <input type="hidden" name="abonnement_id" value="<?= (int)$p['abonnement_id'] ?>">
            <button class="btn btn-danger" type="submit">Annuler</button>
          </form>
        <?php else: ?>—<?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
