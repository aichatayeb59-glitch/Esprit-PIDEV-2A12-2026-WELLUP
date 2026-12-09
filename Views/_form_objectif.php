<?php
/* Champs communs ajouter / modifier (attend $d, $erreurs, $categories) */
$err = fn($c) => isset($erreurs[$c]) ? '<div class="msg-erreur">' . e($erreurs[$c]) . '</div>' : '';
$cls = fn($c) => isset($erreurs[$c]) ? 'champ erreur' : 'champ';
?>
<div class="<?= $cls('titre') ?>">
  <label for="titre">Titre de l'objectif *</label>
  <input type="text" id="titre" name="titre" maxlength="150" value="<?= e($d['titre']) ?>" placeholder="Ex. : Dormir 8 heures par nuit">
  <div class="aide">Entre 3 et 150 caractères. Deux objectifs « en cours » ne peuvent pas avoir le même titre.</div>
  <?= $err('titre') ?>
</div>
<div class="<?= $cls('categorie_id') ?>">
  <label for="categorie_id">Catégorie *</label>
  <select id="categorie_id" name="categorie_id">
    <option value="">— Choisir —</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int) $c['id'] ?>" <?= (int) $d['categorie_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <?= $err('categorie_id') ?>
</div>
<div class="grille-2">
  <div class="<?= $cls('date_debut') ?>">
    <label for="date_debut">Date de début *</label>
    <input type="date" id="date_debut" name="date_debut" value="<?= e($d['date_debut']) ?>">
    <?= $err('date_debut') ?>
  </div>
  <div class="<?= $cls('date_fin') ?>">
    <label for="date_fin">Date de fin *</label>
    <input type="date" id="date_fin" name="date_fin" value="<?= e($d['date_fin']) ?>">
    <div class="aide">Doit être après la date de début.</div>
    <?= $err('date_fin') ?>
  </div>
</div>
<div class="<?= $cls('description') ?>">
  <label for="description">Description <span class="muted">(facultatif)</span></label>
  <textarea id="description" name="description" maxlength="2000" placeholder="Pourquoi cet objectif ? Comment allez-vous l'atteindre ?"><?= e($d['description'] ?? '') ?></textarea>
  <?= $err('description') ?>
</div>
<script>
// Contrôle de saisie côté client (le serveur revérifie tout).
document.currentScript.closest('form').addEventListener('submit', function (ev) {
  var f = this, msgs = [];
  var t = f.titre.value.trim();
  if (t.length < 3 || t.length > 150) msgs.push('Le titre doit contenir entre 3 et 150 caractères.');
  if (!f.categorie_id.value) msgs.push('Choisissez une catégorie.');
  if (!f.date_debut.value || !f.date_fin.value) msgs.push('Les deux dates sont obligatoires.');
  else if (f.date_fin.value <= f.date_debut.value) msgs.push('La date de fin doit être postérieure à la date de début.');
  if (msgs.length) { ev.preventDefault(); alert(msgs.join('\n')); }
});
</script>
