<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion administrateur — WellUp</title>
<link rel="stylesheet" href="../../assets/css/wellup.css?v=6">
<link rel="icon" href="../../assets/img/favicon.svg" type="image/svg+xml">
</head>
<body>
<div class="auth">
  <div class="auth-gauche" style="background:var(--vert-fonce)">
    <?= logo('grand clair') ?>
    <span class="pastille" style="background:#fff;color:var(--vert-fonce);align-self:flex-start">ADMIN PANEL</span>
    <h1>Gestion des objectifs</h1>
    <p>Espace réservé au rôle administrateur : catégories, objectifs de tous les utilisateurs et statistiques.</p>
  </div>
  <div class="auth-droite">
    <form class="auth-form" method="post" action="connexion.php" novalidate>
      <div class="carte carte-bord">
        <h2>Connexion administrateur</h2>
        <?php if (!empty($flash)): ?><div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php if ($erreur): ?><div class="flash flash-erreur"><?= e($erreur) ?></div><?php endif; ?>
        <?= champCsrf() ?>
        <div class="champ"><label for="email">E-mail administrateur</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" autofocus></div>
        <div class="champ"><label for="mdp">Mot de passe</label>
          <input type="password" id="mdp" name="mot_de_passe" autocomplete="current-password"></div>
        <button class="btn btn-vert" type="submit" style="width:100%;justify-content:center">Se connecter</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
