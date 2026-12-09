<h1>Paiements D17</h1>

<section class="panel">
  <h2>Compte qui reçoit l’argent</h2>
  <p class="muted">Le compte <strong>actif</strong> est affiché aux utilisateurs pour leurs nouveaux paiements.</p>
  <?php if (!$comptes): ?><p class="empty">Aucun compte. Ajoutez-en un ci-dessous pour ouvrir les paiements.</p><?php else: ?>
  <div class="scroll"><table>
    <thead><tr><th>Libellé</th><th>Titulaire</th><th>Numéro D17</th><th>État</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($comptes as $c): ?>
      <tr>
        <td><?= ab_e($c['libelle']) ?></td><td><?= ab_e($c['titulaire']) ?></td><td class="mono"><?= ab_e($c['numero_d17']) ?></td>
        <td><span class="badge <?= $c['actif'] ? 'b-actif' : 'b-expire' ?>"><?= $c['actif'] ? 'Actif' : 'Inactif' ?></span></td>
        <td class="actions">
          <a class="btn btn-ghost" href="admin_paiements.php?edit=<?= (int)$c['id'] ?>">Modifier</a>
          <?php if (!$c['actif']): ?>
            <form method="post" action="admin_paiements.php">
              <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
              <input type="hidden" name="action" value="activer_compte">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn" type="submit">Choisir ce compte</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>

  <h2><?= $editCompte ? 'Modifier le compte' : 'Ajouter un compte' ?></h2>
  <form id="form-compte" method="post" action="admin_paiements.php">
    <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
    <input type="hidden" name="action" value="save_compte">
    <input type="hidden" name="id" value="<?= (int)($editCompte['id'] ?? 0) ?>">
    <div class="row">
      <label>Libellé<input name="libelle" required maxlength="80" value="<?= ab_e($editCompte['libelle'] ?? '') ?>"></label>
      <label>Titulaire<input name="titulaire" required maxlength="120" value="<?= ab_e($editCompte['titulaire'] ?? '') ?>"></label>
      <label>Numéro D17 (téléphone ou compte e-Dinar)<input name="numero_d17" required inputmode="numeric" value="<?= ab_e($editCompte['numero_d17'] ?? '') ?>"></label>
    </div>
    <button class="btn" type="submit">Enregistrer</button>
    <?php if ($editCompte): ?><a class="btn btn-ghost" href="admin_paiements.php">Annuler</a><?php endif; ?>
  </form>
</section>

<h2>Opérations</h2>
<form class="filters" method="get" action="admin_paiements.php">
  <label>Statut
    <select name="statut">
      <option value="">Tous</option>
      <?php foreach (['en_attente', 'reussi', 'echoue'] as $s): ?>
        <option value="<?= $s ?>" <?= $statut === $s ? 'selected' : '' ?>><?= ab_e(ab_statutLabel($s)) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Référence, transaction D17 ou n° utilisateur<input name="q" value="<?= ab_e($q) ?>"></label>
  <button class="btn" type="submit">Filtrer</button>
</form>

<?php if (!$paiements): ?>
  <p class="empty">Aucun paiement ne correspond à ces critères.</p>
<?php else: ?>
<div class="scroll"><table>
  <thead><tr><th>Date</th><th>Utilisateur</th><th>Offre</th><th>Montant</th><th>Compte destinataire</th><th>Transaction D17</th><th>Statut</th><th>Décision</th></tr></thead>
  <tbody>
  <?php foreach ($paiements as $p): ?>
    <tr>
      <td><?= ab_e(ab_dateFr($p['created_at'])) ?></td>
      <td>#<?= (int)$p['user_id'] ?></td>
      <td><?= ab_e($p['offre_nom']) ?></td>
      <td><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></td>
      <td><?= ab_e($p['compte_titulaire'] ?? '—') ?> <span class="mono"><?= ab_e($p['compte_numero'] ?? '') ?></span></td>
      <td><span class="mono"><?= ab_e($p['ref_d17'] ?? '—') ?></span><?= $p['expediteur'] ? '<br><small>de ' . ab_e($p['expediteur']) . '</small>' : '' ?><br><small class="muted"><?= ab_e($p['reference']) ?></small></td>
      <td><span class="badge b-<?= ab_e($p['statut']) ?>"><?= ab_e(ab_paiementEtat($p)) ?></span>
        <?= $p['motif_rejet'] ? '<br><small>' . ab_e($p['motif_rejet']) . '</small>' : '' ?></td>
      <td class="actions">
        <?php if ($p['statut'] === 'en_attente'): ?>
          <form method="post" action="admin_paiements.php" onsubmit="return confirm('Confirmer la réception de <?= ab_e(ab_money($p['montant'], $p['devise'])) ?> sur le compte D17 ?');">
            <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
            <input type="hidden" name="action" value="confirmer">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn" type="submit">Confirmer</button>
          </form>
          <form class="form-rejet" method="post" action="admin_paiements.php">
            <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
            <input type="hidden" name="action" value="rejeter">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <input name="motif" placeholder="Motif du rejet" required maxlength="255">
            <button class="btn btn-danger" type="submit">Rejeter</button>
          </form>
        <?php else: ?>—<?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
