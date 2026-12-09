<?php /* Remplacez ce header/footer par le template commun WELLUP du dépôt si besoin. */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>WELLUP — Abonnements</title>
  <link rel="stylesheet" href="assets/css/abonnements.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="abonnements.php">
    <img src="assets/img/logo.png" alt="" class="logo" onerror="this.style.display='none'">
    <span>WELLUP</span>
  </a>
  <nav>
    <a href="abonnements.php">Offres</a>
    <a href="mon_abonnement.php">Mon abonnement</a>
    <a href="historique_paiements.php">Mes paiements</a>
    <?php if (AbAuth::isAdmin()): ?>
      <a href="admin_abonnements.php">Gérer les offres</a>
      <a href="admin_paiements.php">Paiements</a>
    <?php endif; ?>
    <a href="/wellup_utilisateur/">← Accueil</a>
  </nav>
</header>
<main class="page">
<?php if ($f = ab_flash()): ?>
  <div class="alert alert-<?= ab_e($f['type']) ?>" role="status"><?= ab_e($f['msg']) ?></div>
<?php endif; ?>
