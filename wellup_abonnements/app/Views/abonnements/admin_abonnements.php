<h1>Gestion des offres</h1>
<section class="panel">
  <h2><?= $edit ? 'Modifier l’offre' : 'Ajouter une offre' ?></h2>
  <form id="form-offre" method="post" action="admin_abonnements.php">
    <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="row">
      <label>Nom<input name="nom" required value="<?= ab_e($edit['nom'] ?? '') ?>"></label>
      <label>Prix (TND)<input name="prix" required value="<?= ab_e($edit['prix'] ?? '0') ?>"></label>
      <label>Durée (jours)<input name="duree_jours" type="number" min="1" required value="<?= ab_e($edit['duree_jours'] ?? '30') ?>"></label>
    </div>
    <label>Description<input name="description" value="<?= ab_e($edit['description'] ?? '') ?>"></label>
    <label>Avantages (un par ligne)<textarea name="avantages" rows="4"><?= ab_e($edit['avantages'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Enregistrer</button>
    <?php if ($edit): ?><a class="btn btn-ghost" href="admin_abonnements.php">Annuler</a><?php endif; ?>
  </form>
</section>

<div class="scroll"><table>
  <thead><tr><th>Offre</th><th>Prix</th><th>Durée</th><th>État</th><th>Actions</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($offres as $o): ?>
    <tr>
      <td><?= ab_e($o['nom']) ?></td>
      <td><?= ab_e(ab_money($o['prix'], $o['devise'])) ?></td>
      <td><?= (int)$o['duree_jours'] ?> j</td>
      <td><span class="badge <?= $o['actif'] ? 'b-actif' : 'b-expire' ?>"><?= $o['actif'] ? 'Active' : 'Désactivée' ?></span></td>
      <td class="actions">
        <a class="btn btn-ghost" href="admin_abonnements.php?edit=<?= (int)$o['id'] ?>">Modifier</a>
        <form method="post" action="admin_abonnements.php">
          <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
          <input type="hidden" name="action" value="toggle">
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <button class="btn btn-ghost" type="submit"><?= $o['actif'] ? 'Désactiver' : 'Activer' ?></button>
        </form>
        <form method="post" action="admin_abonnements.php" onsubmit="return confirm('Supprimer définitivement cette offre ?');">
          <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <button class="btn btn-danger" type="submit">Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>

<h2>Abonnements des utilisateurs</h2>
<div class="scroll"><table>
  <thead><tr><th>#</th><th>Utilisateur</th><th>Offre</th><th>Statut</th><th>Début</th><th>Fin</th></tr></thead>
  <tbody>
  <?php foreach ($abonnements as $a): ?>
    <tr><td><?= (int)$a['id'] ?></td><td>#<?= (int)$a['user_id'] ?></td><td><?= ab_e($a['offre_nom']) ?></td>
      <td><span class="badge b-<?= ab_e($a['statut']) ?>"><?= ab_e(ab_statutLabel($a['statut'])) ?></span></td>
      <td><?= ab_e(ab_dateFr($a['date_debut'])) ?></td><td><?= ab_e(ab_dateFr($a['date_fin'])) ?></td>
      <td class="actions">
        <?php if (in_array($a['statut'], ['actif', 'annulation_demandee', 'expire'], true)): ?>
          <form method="post" action="admin_abonnements.php">
            <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
            <input type="hidden" name="action" value="abo_update">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <select name="statut">
              <?php foreach (['actif', 'annulation_demandee', 'expire'] as $s): ?>
                <option value="<?= $s ?>" <?= $a['statut'] === $s ? 'selected' : '' ?>><?= ab_e(ab_statutLabel($s)) ?></option>
              <?php endforeach; ?>
            </select>
            <input type="date" name="date_fin" required value="<?= ab_e(substr((string)$a['date_fin'], 0, 10)) ?>">
            <button class="btn btn-ghost" type="submit">Modifier</button>
          </form>
        <?php endif; ?>
        <form method="post" action="admin_abonnements.php" onsubmit="return confirm('Supprimer cet abonnement ?');">
          <input type="hidden" name="csrf" value="<?= ab_e(AbAuth::csrfToken()) ?>">
          <input type="hidden" name="action" value="abo_delete">
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-danger" type="submit">Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
